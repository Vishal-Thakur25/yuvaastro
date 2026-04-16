<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Exception;
use PDF;

class TransactionController extends Controller
{
    public $limit = 15;

    public function index(Request $request)
    {
        try {
            if (!Auth::guard('web')->check()) {
                return redirect('/admin/login');
            }

            $page = $request->page ?? 1;
            $paginationStart = ($page - 1) * $this->limit;
            $searchString = $request->searchString ?? null;
            $transactionType = $request->transactionType ?? null;
            $from_date = $request->from_date ?? null;
            $to_date = $request->to_date ?? null;

            // 1. User Deposits (from 'payment' table)
            $deposits = DB::table('payment as p')
                ->join('users as u', 'u.id', '=', 'p.userId')
                ->select(
                    'p.id',
                    DB::raw("'User Deposit' as type"),
                    'p.created_at',
                    'p.amount',
                    'u.name as party_name',
                    'u.contactNo as contact',
                    DB::raw("p.paymentStatus as status"),
                    DB::raw("'recharge' as transactionType")
                )
                ->where('p.paymentStatus', '=', 'success');

            // 2. Puja & Group Puja Bookings (from wallettransaction joined with order_request)
            $pujas = DB::table('wallettransaction as wt')
                ->join('users as u', 'u.id', '=', 'wt.userId')
                ->join('order_request as orq', 'orq.id', '=', 'wt.orderId')
                ->select(
                    'wt.id',
                    DB::raw("CASE WHEN orq.group_puja_id IS NOT NULL THEN 'Group Puja Booking' ELSE 'Puja Booking' END as type"),
                    'wt.created_at',
                    'wt.amount',
                    'u.name as party_name',
                    'u.contactNo as contact',
                    DB::raw("'Success' as status"),
                    'wt.transactionType'
                )
                ->where('wt.transactionType', '=', 'pujaOrder')
                ->where('wt.isCredit', '=', 0);

            // 3. Product Purchases (from wallettransaction joined with order_request)
            $products = DB::table('wallettransaction as wt')
                ->join('users as u', 'u.id', '=', 'wt.userId')
                ->join('order_request as orq', 'orq.id', '=', 'wt.orderId')
                ->select(
                    'wt.id',
                    DB::raw("'Product Purchase' as type"),
                    'wt.created_at',
                    'wt.amount',
                    'u.name as party_name',
                    'u.contactNo as contact',
                    DB::raw("'Success' as status"),
                    'wt.transactionType'
                )
                ->where('wt.transactionType', '=', 'astromallOrder')
                ->where('wt.isCredit', '=', 0);

            // 4. Astrologer Withdrawals (from withdrawrequest)
            $withdrawals = DB::table('withdrawrequest as wr')
                ->join('astrologers as a', 'a.id', '=', 'wr.astrologerId')
                ->join('users as u', 'u.id', '=', 'a.userId')
                ->select(
                    'wr.id',
                    DB::raw("'Astrologer Withdrawal' as type"),
                    'wr.created_at',
                    'wr.withdrawAmount as amount',
                    'a.name as party_name',
                    'a.contactNo as contact',
                    'wr.status',
                    DB::raw("'withdrawal' as transactionType")
                );

            // Combinig all using Union
            $query = $deposits->union($pujas)->union($products)->union($withdrawals);

            // Applying Filters on the combined query
            $finalQuery = DB::table(DB::raw("({$query->toSql()}) as combined"))
                ->mergeBindings($query);

            if ($searchString) {
                $finalQuery->where(function ($q) use ($searchString) {
                    $q->where('party_name', 'LIKE', "%{$searchString}%")
                      ->orWhere('contact', 'LIKE', "%{$searchString}%");
                });
            }

            if ($transactionType) {
                $finalQuery->where('type', '=', $transactionType);
            }

            if ($from_date && $to_date) {
                $from = Carbon::parse($from_date)->startOfDay();
                $to = Carbon::parse($to_date)->endOfDay();
                $finalQuery->whereBetween('created_at', [$from, $to]);
            }

            $totalRecords = $finalQuery->count();
            $transactions = $finalQuery->orderBy('created_at', 'DESC')
                ->skip($paginationStart)
                ->take($this->limit)
                ->get();

            $totalPages = ceil($totalRecords / $this->limit);
            $start = ($this->limit * ($page - 1)) + 1;
            $end = min($paginationStart + $this->limit, $totalRecords);

            $currencySymbol = DB::table('systemflag')->where('name', 'currencySymbol')->value('value') ?: '₹';

            return view('pages.all-transactions', compact(
                'transactions',
                'searchString',
                'transactionType',
                'from_date',
                'to_date',
                'totalPages',
                'totalRecords',
                'start',
                'end',
                'page',
                'currencySymbol'
            ));

        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function exportCSV(Request $request)
    {
        try {
            $searchString = $request->searchString ?? null;
            $transactionType = $request->transactionType ?? null;
            $from_date = $request->from_date ?? null;
            $to_date = $request->to_date ?? null;

            // Same query logic as index but without pagination
            $deposits = DB::table('payment as p')
                ->join('users as u', 'u.id', '=', 'p.userId')
                ->select('p.id', DB::raw("'User Deposit' as type"), 'p.created_at', 'p.amount', 'u.name as party_name', 'u.contactNo as contact', DB::raw("p.paymentStatus as status"))
                ->where('p.paymentStatus', '=', 'success');

            $pujas = DB::table('wallettransaction as wt')
                ->join('users as u', 'u.id', '=', 'wt.userId')
                ->join('order_request as orq', 'orq.id', '=', 'wt.orderId')
                ->select('wt.id', DB::raw("CASE WHEN orq.group_puja_id IS NOT NULL THEN 'Group Puja Booking' ELSE 'Puja Booking' END as type"), 'wt.created_at', 'wt.amount', 'u.name as party_name', 'u.contactNo as contact', DB::raw("'Success' as status"))
                ->where('wt.transactionType', '=', 'pujaOrder')->where('wt.isCredit', '=', 0);

            $products = DB::table('wallettransaction as wt')
                ->join('users as u', 'u.id', '=', 'wt.userId')
                ->join('order_request as orq', 'orq.id', '=', 'wt.orderId')
                ->select('wt.id', DB::raw("'Product Purchase' as type"), 'wt.created_at', 'wt.amount', 'u.name as party_name', 'u.contactNo as contact', DB::raw("'Success' as status"))
                ->where('wt.transactionType', '=', 'astromallOrder')->where('wt.isCredit', '=', 0);

            $withdrawals = DB::table('withdrawrequest as wr')
                ->join('astrologers as a', 'a.id', '=', 'wr.astrologerId')
                ->select('wr.id', DB::raw("'Astrologer Withdrawal' as type"), 'wr.created_at', 'wr.withdrawAmount as amount', 'a.name as party_name', 'a.contactNo as contact', 'wr.status');

            $query = $deposits->union($pujas)->union($products)->union($withdrawals);
            $finalQuery = DB::table(DB::raw("({$query->toSql()}) as combined"))->mergeBindings($query);

            if ($searchString) {
                $finalQuery->where(function ($q) use ($searchString) {
                    $q->where('party_name', 'LIKE', "%{$searchString}%")->orWhere('contact', 'LIKE', "%{$searchString}%");
                });
            }
            if ($transactionType) $finalQuery->where('type', '=', $transactionType);
            if ($from_date && $to_date) {
                $finalQuery->whereBetween('created_at', [Carbon::parse($from_date)->startOfDay(), Carbon::parse($to_date)->endOfDay()]);
            }

            $data = $finalQuery->orderBy('created_at', 'DESC')->get();

            $filename = 'transactions_report_' . now()->format('Ymd_His') . '.csv';
            $headers = ["Content-Type" => "text/csv", "Content-Disposition" => "attachment; filename={$filename}"];

            $callback = function() use ($data) {
                $file = fopen('php://output', 'w');
                fputcsv($file, ['ID', 'Type', 'Date', 'Party Name', 'Contact', 'Amount', 'Status']);
                foreach ($data as $row) {
                    fputcsv($file, [$row->id, $row->type, $row->created_at, $row->party_name, $row->contact, $row->amount, $row->status]);
                }
                fclose($file);
            };

            return response()->stream($callback, 200, $headers);

        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function exportPDF(Request $request)
    {
        try {
            $searchString = $request->searchString ?? null;
            $transactionType = $request->transactionType ?? null;
            $from_date = $request->from_date ?? null;
            $to_date = $request->to_date ?? null;

            // Reuse query logic
            $deposits = DB::table('payment as p')
                ->join('users as u', 'u.id', '=', 'p.userId')
                ->select('p.id', DB::raw("'User Deposit' as type"), 'p.created_at', 'p.amount', 'u.name as party_name', 'u.contactNo as contact', DB::raw("p.paymentStatus as status"))
                ->where('p.paymentStatus', '=', 'success');

            $pujas = DB::table('wallettransaction as wt')
                ->join('users as u', 'u.id', '=', 'wt.userId')
                ->join('order_request as orq', 'orq.id', '=', 'wt.orderId')
                ->select('wt.id', DB::raw("CASE WHEN orq.group_puja_id IS NOT NULL THEN 'Group Puja Booking' ELSE 'Puja Booking' END as type"), 'wt.created_at', 'wt.amount', 'u.name as party_name', 'u.contactNo as contact', DB::raw("'Success' as status"))
                ->where('wt.transactionType', '=', 'pujaOrder')->where('wt.isCredit', '=', 0);

            $products = DB::table('wallettransaction as wt')
                ->join('users as u', 'u.id', '=', 'wt.userId')
                ->join('order_request as orq', 'orq.id', '=', 'wt.orderId')
                ->select('wt.id', DB::raw("'Product Purchase' as type"), 'wt.created_at', 'wt.amount', 'u.name as party_name', 'u.contactNo as contact', DB::raw("'Success' as status"))
                ->where('wt.transactionType', '=', 'astromallOrder')->where('wt.isCredit', '=', 0);

            $withdrawals = DB::table('withdrawrequest as wr')
                ->join('astrologers as a', 'a.id', '=', 'wr.astrologerId')
                ->select('wr.id', DB::raw("'Astrologer Withdrawal' as type"), 'wr.created_at', 'wr.withdrawAmount as amount', 'a.name as party_name', 'a.contactNo as contact', 'wr.status');

            $query = $deposits->union($pujas)->union($products)->union($withdrawals);
            $finalQuery = DB::table(DB::raw("({$query->toSql()}) as combined"))->mergeBindings($query);

            if ($searchString) {
                $finalQuery->where(function ($q) use ($searchString) {
                    $q->where('party_name', 'LIKE', "%{$searchString}%")->orWhere('contact', 'LIKE', "%{$searchString}%");
                });
            }
            if ($transactionType) $finalQuery->where('type', '=', $transactionType);
            if ($from_date && $to_date) {
                $finalQuery->whereBetween('created_at', [Carbon::parse($from_date)->startOfDay(), Carbon::parse($to_date)->endOfDay()]);
            }

            $data = $finalQuery->orderBy('created_at', 'DESC')->get();
            $currencySymbol = DB::table('systemflag')->where('name', 'currencySymbol')->value('value') ?: '₹';

            $pdf = PDF::loadView('reports.transactions_pdf', [
                'transactions' => $data,
                'currencySymbol' => $currencySymbol,
                'generated_at' => now()->format('d-m-Y h:i A'),
                'filters' => [
                    'type' => $transactionType ?? 'All',
                    'range' => ($from_date && $to_date) ? "$from_date to $to_date" : 'All Time'
                ]
            ]);

            return $pdf->download('Transactions_Report_' . now()->format('Ymd_His') . '.pdf');

        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
