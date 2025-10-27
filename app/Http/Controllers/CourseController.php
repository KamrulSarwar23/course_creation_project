<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Module;
use App\Models\Content;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CourseController extends Controller
{
    public function create()
    {
        return view('courses.create');
    }

  public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'title' => 'required|string',
        'description' => 'required|string',
        'category' => 'required|string',
        'feature_video' => 'nullable|file|mimes:mp4,avi,mov,wmv',
        'modules' => 'required|array',
        'modules.*.title' => 'required|string',
        'modules.*.order' => 'required|integer',
        'modules.*.contents' => 'required|array',
        'modules.*.contents.*.type' => 'required|in:text,image,video,link',
        'modules.*.contents.*.content' => 'required|string',
        'modules.*.contents.*.order' => 'required|integer',
        'modules.*.contents.*.file' => 'nullable|file|mimes:jpg,jpeg,png,gif,mp4,avi,mov,wmv',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'errors' => $validator->errors()
        ], 422);
    }

    try {
        \DB::beginTransaction();

        // Create course
        $courseData = [
            'title' => $request->title,
            'description' => $request->description,
            'category' => $request->category,
        ];

        // Handle feature video upload
        if ($request->hasFile('feature_video')) {
            $featureVideo = $request->file('feature_video');
            $featureVideoPath = $featureVideo->store('courses/feature_videos', 'public');
            $courseData['feature_video_path'] = $featureVideoPath;
            $courseData['feature_video_original_name'] = $featureVideo->getClientOriginalName();
        }

        $course = Course::create($courseData);

        // Create modules and contents
        foreach ($request->modules as $moduleData) {
            $module = Module::create([
                'course_id' => $course->id,
                'title' => $moduleData['title'],
                'order' => $moduleData['order']
            ]);

            foreach ($moduleData['contents'] as $contentData) {
                $content = [
                    'module_id' => $module->id,
                    'type' => $contentData['type'],
                    'content' => $contentData['content'],
                    'order' => $contentData['order']
                ];

                // Handle file upload for content
                if (isset($contentData['file']) && $contentData['file']) {
                    $file = $contentData['file'];
                    $filePath = $file->store('courses/content_files', 'public');
                    $content['file_path'] = $filePath;
                    $content['file_original_name'] = $file->getClientOriginalName();
                }

                Content::create($content);
            }
        }

        \DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Course created successfully!',
            'course_id' => $course->id
        ]);

    } catch (\Exception $e) {
        \DB::rollBack();

        return response()->json([
            'success' => false,
            'message' => 'Failed to create course: ' . $e->getMessage()
        ], 500);
    }
}

    public function show($id)
    {
        $course = Course::with('modules.contents')->findOrFail($id);
        return view('courses.show', compact('course'));
    }
}
