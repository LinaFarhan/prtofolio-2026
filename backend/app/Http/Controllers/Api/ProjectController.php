<?php
// app/Http/Controllers/Api/ProjectController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * عرض قائمة بجميع المشاريع مع المهارات المرتبطة بها.
     */
    public function index()
    {
        // جلب كل المشاريع مع المهارات الخاصة بكل مشروع
        $projects = Project::with('skills')->get();

        return response()->json($projects);
    }

    // ... يمكن ترك باقي الدوال (store, show, etc.) للمراحل القادمة
}
