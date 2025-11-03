<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BulkActionController extends Controller
{
    public function bulkDelete(Request $request, $model)
    {
        $ids = $request->ids;

        if (!empty($ids)) {
            $modelClass = '\\App\\Models\\' . ucfirst($model);
            if (class_exists($modelClass)) {
                $modelClass::whereIn('id', $ids)->delete();
            }
        }

        return redirect()->back()->with('success', 'Items deleted successfully');
    }
}
