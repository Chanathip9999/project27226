<?php

namespace App\Http\Controllers\Hotel;

use App\Http\Controllers\Controller;
use App\Models\Rooms;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * อัปโหลดรูปภาพห้องพัก
     */
    public function uploadImage(Request $request, Rooms $room)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('image')) {
            // ลบรูปเก่าถ้ามี
            if ($room->image) {
                $oldPath = storage_path('app/public/' . $room->image);
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }

            // อัปโหลดรูปใหม่
            $path = $request->file('image')->store('rooms', 'public');
            $room->update(['image' => $path]);
        }

        return back()->with('success', 'อัปโหลดรูปภาพสำเร็จแล้ว');
    }
}
