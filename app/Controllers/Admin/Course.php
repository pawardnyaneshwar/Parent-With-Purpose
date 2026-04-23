<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CommonModel;
use App\Libraries\S3Uploader;

class Course extends BaseController
{
    public function __construct()
    {
        $this->session = \Config\Services::session();
        $this->commonModel = new CommonModel();
        $this->sidebarData = $this->loadSidebarCounts();
    }

    // ------------------ LIST ------------------ //
    public function index()
    {
        $db = \Config\Database::connect();
        $data['metatitle'] = "All Courses";

        $data['alldata'] = $db->table('pp_courses c')
            ->select('c.*, cat.name as category_name')
            ->join('pp_course_categories cat', 'cat.id = c.category_id', 'left')
            ->orderBy('c.created_at', 'DESC')
            ->get()
            ->getResult();

        return view('admin/courses/all-course', array_merge($data, $this->sidebarData));
    }

    // ------------------ STEP 1: BASIC INFO ------------------ //
    public function addCourse()
    {
        $data['metatitle'] = "Add Course";
        $data['categories'] = $this->commonModel->allFetchd('pp_course_categories', ['status' => 1]);
        $data['levels']     = $this->commonModel->allFetchd('pp_course_levels', ['status' => 1]);
        $data['languages']  = $this->commonModel->allFetchd('pp_course_languages', ['status' => 1]);

        return view('admin/courses/add-course', array_merge($data, $this->sidebarData));

    }

    public function createCourse()
    {
        $title = $this->request->getPost('title');
        $slug  = $this->generateSlug($title);

        $save = [
            'category_id'       => $this->request->getPost('category_id'),
            'level_id'          => $this->request->getPost('level_id'),
            'language_id'       => $this->request->getPost('language_id'),
            'instructor_id'     => 1, // Directly Admin
            'title'             => $title,
            'slug'              => $slug,
            'short_description' => $this->request->getPost('short_description'),
            'description'       => $this->request->getPost('description'),
            'price'             => $this->request->getPost('price'),
            'discount_price'    => $this->request->getPost('discount_price'),
            'status'            => $this->request->getPost('status'),
        ];


        $courseId = $this->commonModel->insertData('pp_courses', $save);
        if ($courseId) {
            return redirect()->to(base_url('admin/course-media/' . $courseId));
        }

        $this->session->setFlashdata('error', 'Something went wrong.');
        return redirect()->back()->withInput();
    }

    public function editCourse($id)
    {
        $data['metatitle']  = "Edit Course";
        $data['det']        = $this->commonModel->fs('pp_courses', ['id' => $id]);
        $data['categories'] = $this->commonModel->allFetchd('pp_course_categories', ['status' => 1]);
        $data['levels']     = $this->commonModel->allFetchd('pp_course_levels', ['status' => 1]);
        $data['languages']  = $this->commonModel->allFetchd('pp_course_languages', ['status' => 1]);

        return view('admin/courses/edit-course', array_merge($data, $this->sidebarData));

    }

    public function updateCourse()
    {
        $id    = $this->request->getPost('id');
        $title = $this->request->getPost('title');
        
        $save = [
            'category_id'       => $this->request->getPost('category_id'),
            'level_id'          => $this->request->getPost('level_id'),
            'language_id'       => $this->request->getPost('language_id'),
            'instructor_id'     => 1, // Directly Admin
            'title'             => $title,
            'short_description' => $this->request->getPost('short_description'),
            'description'       => $this->request->getPost('description'),
            'price'             => $this->request->getPost('price'),
            'discount_price'    => $this->request->getPost('discount_price'),
            'status'            => $this->request->getPost('status'),
        ];


        if ($this->commonModel->updateData('pp_courses', $save, ['id' => $id])) {
            $this->session->setFlashdata('success', 'Course updated successfully.');
            return redirect()->to(base_url('admin/course-media/' . $id));
        }

        $this->session->setFlashdata('error', 'Update failed.');
        return redirect()->back();
    }

    public function deleteCourse()
    {
        $id = $this->request->getPost('deleteId');
        $course = $this->commonModel->fs('pp_courses', ['id' => $id]);
        if ($course) {
            $s3 = new S3Uploader();
            // Delete thumbnail from S3
            if (!empty($course->thumbnail)) {
                try { $s3->deleteByName1('uploads/courses/' . $course->thumbnail); } catch (\Exception $e) {}
            }
            // Delete video_file from S3
            if (!empty($course->video_file)) {
                try { $s3->deleteByName1('uploads/courses/' . $course->video_file); } catch (\Exception $e) {}
            }
            
            // Delete course
            $this->commonModel->deleteData('pp_courses', ['id' => $id]);
            $this->session->setFlashdata('success', 'Course deleted successfully.');
        } else {
            $this->session->setFlashdata('error', 'Course not found.');
        }
        return redirect()->to(base_url('admin/courses'));
    }


    // ------------------ STEP 2: MEDIA ------------------ //
    public function courseMedia($id)
    {
        $data['metatitle'] = "Course Media";
        $data['det']       = $this->commonModel->fs('pp_courses', ['id' => $id]);
        return view('admin/courses/course-media', array_merge($data, $this->sidebarData));
    }

    public function updateCourseMedia()
    {
        $id          = $this->request->getPost('id');
        $old         = $this->commonModel->fs('pp_courses', ['id' => $id]);
        $videoSource = $this->request->getPost('video_source');
        $videoLink   = $this->request->getPost('video_link');
        $videoFile   = $old->video_file ?? null;

        // ---- Thumbnail upload ----
        $thumbnail = $old->thumbnail;
        $thumbFile = $this->request->getFile('thumbnail');
        if ($thumbFile && $thumbFile->isValid() && !$thumbFile->hasMoved()) {
            try {
                $s3      = new S3Uploader();
                $newName = $thumbFile->getRandomName();
                $dir     = FCPATH . 'uploads/courses';
                if (!is_dir($dir)) mkdir($dir, 0777, true);
                if (!empty($thumbnail)) { $s3->deleteByName1('uploads/courses/' . $thumbnail); }
                $thumbFile->move($dir, $newName);
                $s3->upload($dir . '/' . $newName, 'uploads/courses/' . $newName);
                @unlink($dir . '/' . $newName);
                $thumbnail = $newName;
            } catch (\Exception $e) {
                $this->session->setFlashdata('error', 'Thumbnail upload error: ' . $e->getMessage());
            }
        }

        // ---- Video upload (if Upload source) ----
        if ($videoSource === 'Upload') {
            $file = $this->request->getFile('video_file');
            if ($file && $file->isValid() && !$file->hasMoved()) {
                try {
                    $s3      = new S3Uploader();
                    $newName = $file->getRandomName();
                    $dir     = FCPATH . 'uploads/courses';
                    $s3Key   = 'uploads/courses/' . $newName;
                    if (!is_dir($dir)) mkdir($dir, 0777, true);
                    if (!empty($videoFile)) { $s3->deleteByName1('uploads/courses/' . $videoFile); }
                    $file->move($dir, $newName);
                    $s3->upload($dir . '/' . $newName, $s3Key);
                    @unlink($dir . '/' . $newName);
                    $videoFile = $newName;
                    $videoLink = null;
                } catch (\Exception $e) {
                    $this->session->setFlashdata('error', 'Video upload error: ' . $e->getMessage());
                }
            } elseif ($file && !$file->isValid()) {
                $errCode = $file->getError();
                if ($errCode == UPLOAD_ERR_NO_FILE && !empty($videoFile)) {
                    // Do nothing — user is keeping the existing video file
                } else {
                    $msgs = [
                        UPLOAD_ERR_INI_SIZE => 'File exceeds PHP limit (' . ini_get('upload_max_filesize') . ')',
                        UPLOAD_ERR_NO_FILE  => 'No file selected',
                    ];
                    $this->session->setFlashdata('error', 'Video upload failed: ' . ($msgs[$errCode] ?? 'Error '.$errCode));
                }
            }
            // else: no new file → keep old $videoFile
        } else {
            // Switched back to Link — clear old uploaded file
            if (!empty($videoFile)) {
                try { (new S3Uploader())->deleteByName1('uploads/courses/' . $videoFile); } catch (\Exception $e) {}
            }
            $videoFile = null;
        }

        $save = [
            'thumbnail'    => $thumbnail,
            'video_source' => $videoSource,
            'video_link'   => $videoLink,
            'video_file'   => $videoFile,
        ];

        $this->commonModel->updateData('pp_courses', $save, ['id' => $id]);
        return redirect()->to(base_url('admin/course-curriculum/' . $id));
    }


    // ------------------ STEP 3: CURRICULUM ------------------ //
    public function courseCurriculum($id)
    {
        $data['metatitle'] = "Course Curriculum";
        $data['det']       = $this->commonModel->fs('pp_courses', ['id' => $id]);
        
        $db = \Config\Database::connect();
        $data['modules'] = $db->table('pp_course_modules')
            ->where('course_id', $id)
            ->orderBy('serial_number', 'ASC')
            ->get()
            ->getResult();


        // Add lesson count to each module
        foreach ($data['modules'] as &$m) {
            $m->total_lessons = $db->table('pp_course_lessons')->where('module_id', $m->id)->countAllResults();
        }

        return view('admin/courses/course-curriculum', array_merge($data, $this->sidebarData));
    }

    // Module CRUD (AJAX or simple post)
    public function addModule()
    {
        $db        = \Config\Database::connect();
        $courseId  = $this->request->getPost('course_id');
        $name      = trim($this->request->getPost('module_name'));

        // Duplicate check: same name in same course
        $exists = $db->table('pp_course_modules')
            ->where('course_id', $courseId)
            ->where('module_name', $name)
            ->countAllResults();
        if ($exists) {
            $this->session->setFlashdata('error', 'A module named "' . $name . '" already exists in this course.');
            return redirect()->back();
        }

        $save = [
            'course_id'     => $courseId,
            'serial_number' => $this->request->getPost('serial_number'),
            'module_name'   => $name,
            'status'        => $this->request->getPost('status') == 'on' ? 1 : 0
        ];
        $this->commonModel->insertData('pp_course_modules', $save);
        $this->session->setFlashdata('success', 'Module added successfully.');
        return redirect()->back();
    }




    public function updateModule()
    {
        $db   = \Config\Database::connect();
        $id   = $this->request->getPost('id');
        $name = trim($this->request->getPost('module_name'));

        // Get the course_id of this module first
        $mod = $this->commonModel->fs('pp_course_modules', ['id' => $id]);

        // Duplicate check: same name in same course, excluding self
        $exists = $db->table('pp_course_modules')
            ->where('course_id', $mod->course_id)
            ->where('module_name', $name)
            ->where('id !=', $id)
            ->countAllResults();
        if ($exists) {
            $this->session->setFlashdata('error', 'A module named "' . $name . '" already exists in this course.');
            return redirect()->back();
        }

        $save = [
            'serial_number' => $this->request->getPost('serial_number'),
            'module_name'   => $name,
            'status'        => $this->request->getPost('status') == 'on' ? 1 : 0
        ];
        $this->commonModel->updateData('pp_course_modules', $save, ['id' => $id]);
        $this->session->setFlashdata('success', 'Module updated successfully.');
        return redirect()->back();
    }



    public function deleteModule()
    {
        $id = $this->request->getPost('deleteId');
        if ($this->commonModel->deleteData('pp_course_modules', ['id' => $id])) {
            $this->session->setFlashdata('success', 'Module deleted successfully.');
        } else {
            $this->session->setFlashdata('error', 'Module deletion failed.');
        }
        return redirect()->back();
    }


    // Lesson Management
    public function lessonList($moduleId)
    {
        $db = \Config\Database::connect();
        $data['module'] = $this->commonModel->fs('pp_course_modules', ['id' => $moduleId]);
        $data['course'] = $this->commonModel->fs('pp_courses', ['id' => $data['module']->course_id]);
        $data['lessons'] = $db->table('pp_course_lessons')
            ->where('module_id', $moduleId)
            ->orderBy('serial_number', 'ASC')
            ->get()
            ->getResult();

        
        $data['metatitle'] = "Lesson List";
        return view('admin/courses/lesson-list', array_merge($data, $this->sidebarData));
    }

    public function addLesson()
    {
        $db        = \Config\Database::connect();
        $moduleId  = $this->request->getPost('module_id');
        $name      = trim($this->request->getPost('lesson_name'));

        // Duplicate check: same lesson name in same module
        $exists = $db->table('pp_course_lessons')
            ->where('module_id', $moduleId)
            ->where('lesson_name', $name)
            ->countAllResults();
        if ($exists) {
            $this->session->setFlashdata('error', 'A lesson named "' . $name . '" already exists in this module.');
            return redirect()->back();
        }

        $videoSource = $this->request->getPost('video_source');
        $lessonVideo = $this->request->getPost('lesson_video');
        $videoFile   = null;

        if ($videoSource === 'Upload') {
            $file = $this->request->getFile('video_file');

            if (!$file || !$file->isValid()) {
                // Diagnose why the file is invalid
                $errCode = $file ? $file->getError() : -1;
                $msgMap  = [
                    UPLOAD_ERR_INI_SIZE   => 'File exceeds PHP upload_max_filesize (' . ini_get('upload_max_filesize') . ')',
                    UPLOAD_ERR_FORM_SIZE  => 'File exceeds form MAX_FILE_SIZE',
                    UPLOAD_ERR_PARTIAL    => 'File only partially uploaded',
                    UPLOAD_ERR_NO_FILE    => 'No file was submitted',
                    UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
                    UPLOAD_ERR_CANT_WRITE => 'Cannot write to disk',
                ];
                $errMsg = $msgMap[$errCode] ?? 'Unknown upload error code: ' . $errCode;
                $this->session->setFlashdata('error', 'Video upload failed: ' . $errMsg);
                // Still save lesson without video
            } elseif ($file->hasMoved()) {
                $this->session->setFlashdata('error', 'Video upload failed: file already moved.');
            } else {
                try {
                    $s3      = new S3Uploader();
                    $newName = $file->getRandomName();
                    $dir     = FCPATH . 'uploads/lessons';
                    $s3Key   = 'uploads/lessons/' . $newName;

                    if (!is_dir($dir)) mkdir($dir, 0777, true);
                    $file->move($dir, $newName);
                    $s3->upload($dir . '/' . $newName, $s3Key);

                    // Set DB values BEFORE unlink so they're always saved
                    $videoFile   = $newName;
                    $lessonVideo = null;

                    // Try to remove local copy after successful S3 upload
                    if (!unlink($dir . '/' . $newName)) {
                        log_message('error', 'unlink failed for lesson video: ' . $dir . '/' . $newName);
                    }

                    $this->session->setFlashdata('success', 'Video uploaded to S3 successfully.');
                } catch (\Exception $e) {
                    $this->session->setFlashdata('error', 'S3 upload error: ' . $e->getMessage());
                }
            }
        }

        $save = [
            'module_id'     => $this->request->getPost('module_id'),
            'serial_number' => $this->request->getPost('serial_number'),
            'lesson_name'   => $this->request->getPost('lesson_name'),
            'video_source'  => $videoSource,
            'lesson_video'  => $lessonVideo,
            'video_file'    => $videoFile,
            'duration'      => $this->request->getPost('duration'),
            'description'   => $this->request->getPost('description'),
            'visibility'    => $this->request->getPost('is_public') == 'on' ? 'Public' : 'Private',
            'status'        => $this->request->getPost('status') == 'on' ? 1 : 0
        ];
        $this->commonModel->insertData('pp_course_lessons', $save);
        if (empty($this->session->getFlashdata('error')) && empty($this->session->getFlashdata('success'))) {
            $this->session->setFlashdata('success', 'Lesson added successfully.');
        }
        return redirect()->back();
    }




    public function updateLesson()
    {
        $db          = \Config\Database::connect();
        $id          = $this->request->getPost('id');
        $old         = $this->commonModel->fs('pp_course_lessons', ['id' => $id]);
        $name        = trim($this->request->getPost('lesson_name'));

        // Duplicate check: same lesson name in same module, excluding self
        $exists = $db->table('pp_course_lessons')
            ->where('module_id', $old->module_id)
            ->where('lesson_name', $name)
            ->where('id !=', $id)
            ->countAllResults();
        if ($exists) {
            $this->session->setFlashdata('error', 'A lesson named "' . $name . '" already exists in this module.');
            return redirect()->back();
        }

        $videoSource = $this->request->getPost('video_source');
        $lessonVideo = $this->request->getPost('lesson_video');
        $videoFile   = $old->video_file ?? null;

        if ($videoSource === 'Upload') {
            $file = $this->request->getFile('video_file');

            if ($file && $file->isValid() && !$file->hasMoved()) {
                try {
                    $s3  = new S3Uploader();
                    if (!empty($videoFile)) {
                        $s3->deleteByName1('uploads/lessons/' . $videoFile);
                    }
                    $newName = $file->getRandomName();
                    $dir     = FCPATH . 'uploads/lessons';
                    $s3Key   = 'uploads/lessons/' . $newName;

                    if (!is_dir($dir)) mkdir($dir, 0777, true);
                    $file->move($dir, $newName);
                    $s3->upload($dir . '/' . $newName, $s3Key);
                    @unlink($dir . '/' . $newName);

                    $videoFile   = $newName;
                    $lessonVideo = null;
                    $this->session->setFlashdata('success', 'Video uploaded successfully.');
                } catch (\Exception $e) {
                    $this->session->setFlashdata('error', 'S3 upload error: ' . $e->getMessage());
                }
            } elseif ($file && !$file->isValid()) {
                $errCode = $file->getError();
                if ($errCode == UPLOAD_ERR_NO_FILE && !empty($videoFile)) {
                    // Do nothing — user is keeping the existing video file
                } else {
                    $msgMap  = [
                        UPLOAD_ERR_INI_SIZE   => 'File exceeds PHP limit (' . ini_get('upload_max_filesize') . ')',
                        UPLOAD_ERR_NO_FILE    => 'No file selected',
                        UPLOAD_ERR_PARTIAL    => 'File partially uploaded',
                        UPLOAD_ERR_NO_TMP_DIR => 'Missing tmp folder',
                        UPLOAD_ERR_CANT_WRITE => 'Cannot write to disk',
                    ];
                    $errMsg = $msgMap[$errCode] ?? 'Upload error code: ' . $errCode;
                    $this->session->setFlashdata('error', 'Video upload failed: ' . $errMsg);
                }
            }
            // else: no new file chosen — keep existing video_file
        } else {
            if (!empty($videoFile)) {
                try {
                    $s3 = new S3Uploader();
                    $s3->deleteByName1('uploads/lessons/' . $videoFile);
                } catch (\Exception $e) { /* silent */ }
            }
            $videoFile = null;
        }

        $save = [
            'serial_number' => $this->request->getPost('serial_number'),
            'lesson_name'   => $this->request->getPost('lesson_name'),
            'video_source'  => $videoSource,
            'lesson_video'  => $lessonVideo,
            'video_file'    => $videoFile,
            'duration'      => $this->request->getPost('duration'),
            'description'   => $this->request->getPost('description'),
            'visibility'    => $this->request->getPost('is_public') == 'on' ? 'Public' : 'Private',
            'status'        => $this->request->getPost('status') == 'on' ? 1 : 0
        ];
        $this->commonModel->updateData('pp_course_lessons', $save, ['id' => $id]);
        if (empty($this->session->getFlashdata('error')) && empty($this->session->getFlashdata('success'))) {
            $this->session->setFlashdata('success', 'Lesson updated successfully.');
        }
        return redirect()->back();
    }

    public function deleteLesson()
    {
        $id = $this->request->getPost('deleteId');
        $lesson = $this->commonModel->fs('pp_course_lessons', ['id' => $id]);
        if ($lesson) {
            // Delete associated S3 video file if it exists
            if (!empty($lesson->video_file)) {
                try {
                    $s3 = new S3Uploader();
                    $s3->deleteByName1('uploads/lessons/' . $lesson->video_file);
                } catch (\Exception $e) {
                    log_message('error', 'S3 delete error when deleting lesson: ' . $e->getMessage());
                }
            }
            $this->commonModel->deleteData('pp_course_lessons', ['id' => $id]);
            $this->session->setFlashdata('success', 'Lesson deleted successfully.');
        } else {
            $this->session->setFlashdata('error', 'Lesson not found.');
        }
        return redirect()->back();
    }







    // ------------------ STEP 4: SEO ------------------ //
    public function courseSeo($id)
    {
        $data['metatitle'] = "Course SEO";
        $data['det']       = $this->commonModel->fs('pp_courses', ['id' => $id]);
        return view('admin/courses/course-seo', array_merge($data, $this->sidebarData));
    }

    public function updateCourseSeo()
    {
        $id = $this->request->getPost('id');
        $save = [
            'seo_title'       => $this->request->getPost('seo_title'),
            'seo_keywords'    => $this->request->getPost('seo_keywords'),
            'seo_description' => $this->request->getPost('seo_description')
        ];
        $this->commonModel->updateData('pp_courses', $save, ['id' => $id]);
        $this->session->setFlashdata('success', 'Course SEO updated successfully.');
        return redirect()->to(base_url('admin/course-review/' . $id));
    }




    // ------------------ STEP 5: REVIEW ------------------ //
    public function courseReview($id)
    {
        $db = \Config\Database::connect();
        $data['metatitle'] = "Course Review";
        
        $data['det'] = $db->table('pp_courses c')
            ->select('c.*, cat.name as category_name, lvl.name as level_name, lng.name as language_name, ins.name as instructor_name')
            ->join('pp_course_categories cat', 'cat.id = c.category_id', 'left')
            ->join('pp_course_levels lvl', 'lvl.id = c.level_id', 'left')
            ->join('pp_course_languages lng', 'lng.id = c.language_id', 'left')
            ->join('pp_course_instructors ins', 'ins.id = c.instructor_id', 'left')
            ->where('c.id', $id)
            ->get()
            ->getRow();

        $data['modules'] = $db->table('pp_course_modules')
            ->where('course_id', $id)
            ->orderBy('serial_number', 'ASC')
            ->get()
            ->getResult();

        foreach ($data['modules'] as &$m) {
            $m->lessons = $db->table('pp_course_lessons')
                ->where('module_id', $m->id)
                ->orderBy('serial_number', 'ASC')
                ->get()
                ->getResult();
        }

        return view('admin/courses/course-review', array_merge($data, $this->sidebarData));
    }


    // ------------------ HELPERS ------------------ //
    private function generateSlug($title)
    {
        $slug = strtolower(trim($title));
        $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
        $slug = preg_replace('/-+/', '-', $slug);
        return trim($slug, '-');
    }
}
