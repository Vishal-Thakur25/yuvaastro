<?php

namespace App\Http\Controllers\API\User;

use App\Http\Controllers\Controller;
use App\Models\DonationOption;
use Illuminate\Http\Request;

class DonationController extends Controller
{
    public function getDonationOptions()
    {
        try {
            $options = DonationOption::where('status', 1)
                ->orderBy('display_order', 'asc')
                ->get()
                ->map(function($option) {
                    return [
                        'id' => $option->id,
                        'title' => $option->title,
                        'image' => $option->image ? full_asset_path($option->image) : null,
                        'amount' => $option->amount,
                        'display_order' => $option->display_order,
                    ];
                });

            return response()->json([
                'success' => true,
                'recordList' => $options,
                'status' => 200,
                'message' => 'Donation options fetched successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'status' => 500,
                'message' => $e->getMessage()
            ]);
        }
    }
}
