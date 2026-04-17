<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DonationOption;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Helpers\StorageHelper;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;

class DonationOptionController extends Controller
{
    public function index()
    {
        $donationOptions = DonationOption::orderBy('display_order', 'asc')->get();
        return view('pages.donations.options', compact('donationOptions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'amount' => 'nullable|numeric',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $data = $request->except('image');
        
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileContent = file_get_contents($file->getRealPath());
            $time = Carbon::now()->timestamp;
            $fileName = 'donation_' . $time . '.' . $file->getClientOriginalExtension();
            $data['image'] = StorageHelper::uploadToActiveStorage($fileContent, $fileName, 'donations');
        }

        DonationOption::create($data);

        return redirect()->back()->with('success', 'Donation option added successfully');
    }

    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:donation_options,id',
            'title' => 'required',
            'amount' => 'nullable|numeric',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $option = DonationOption::find($request->id);
        $data = $request->except(['image', 'id']);

        if ($request->hasFile('image')) {
            // Handle image upload using the project's StorageHelper
            $file = $request->file('image');
            $fileContent = file_get_contents($file->getRealPath());
            $time = Carbon::now()->timestamp;
            $fileName = 'donation_' . $option->id . '_' . $time . '.' . $file->getClientOriginalExtension();
            
            // Delete old file if local
            if ($option->image && str_contains($option->image, 'storage')) {
                $oldPath = public_path(str_replace('public/', '', $option->image));
                if (File::exists($oldPath)) {
                    File::delete($oldPath);
                }
            }
            
            $data['image'] = StorageHelper::uploadToActiveStorage($fileContent, $fileName, 'donations');
        }

        $option->update($data);

        return redirect()->back()->with('success', 'Donation option updated successfully');
    }

    public function destroy($id)
    {
        $option = DonationOption::findOrFail($id);
        
        // Delete file if local
        if ($option->image && str_contains($option->image, 'storage')) {
            $oldPath = public_path(str_replace('public/', '', $option->image));
            if (File::exists($oldPath)) {
                File::delete($oldPath);
            }
        }
        
        $option->delete();

        return redirect()->back()->with('success', 'Donation option deleted successfully');
    }

    public function statusApi(Request $request)
    {
        $option = DonationOption::findOrFail($request->id);
        $option->status = $request->status;
        $option->save();

        return response()->json([
            'status' => 200,
            'message' => 'Status updated successfully',
        ]);
    }

    public function duplicate($id)
    {
        try {
            $option = DonationOption::findOrFail($id);
            $newOption = $option->replicate();
            $newOption->title = $option->title . ' (Copy)';
            $newOption->save();

            return redirect()->back()->with('success', 'Donation option duplicated successfully. You can now edit the duplicate.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error duplicating option: ' . $e->getMessage());
        }
    }
}
