<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CommonModel;
use App\Libraries\S3Uploader;

class Products extends BaseController
{
    protected $commonModel;
    protected $s3;

    public function __construct()
    {
        helper(['form', 'text','general']);
            $this->session = \Config\Services::session();

        
        $this->commonModel = new CommonModel();
        $this->s3 = new S3Uploader();
                $this->sidebarData = $this->loadSidebarCounts();

    }

    // =======================
    // LIST
    // =======================
    public function index()
    {
        $data['metatitle'] = "All Products";
        $data['categories'] = $this->commonModel->allFetchd('product_categories', ['status' => 1]);

        $builder = $this->commonModel->db
            ->table('pp_products p')
            ->select("
                p.*,
                GROUP_CONCAT(c.name ORDER BY c.name SEPARATOR ', ') AS category_name
            ")
            ->join('product_category_map pcm', 'pcm.product_id = p.id', 'left')
            ->join('product_categories c', 'c.id = pcm.category_id', 'left');

        // Filters
        $category_id = $this->request->getGet('category_id');
        $gender      = $this->request->getGet('gender');
        $age_group   = $this->request->getGet('age_group');

        if (!empty($category_id)) {
            $builder->where('pcm.category_id', $category_id);
        }

        if (!empty($gender)) {
            // Check if gender is stored in the list or is unisex/empty
            $builder->where("JSON_CONTAINS(p.gender, '\"$gender\"')");
        }

        if (!empty($age_group)) {
            $builder->where("JSON_CONTAINS(p.age_group, '\"$age_group\"')");
        }

        $data['alldata'] = $builder->groupBy('p.id')
            ->orderBy('p.id', 'DESC')
            ->get()
            ->getResult();

        $data['filter'] = [
            'category_id' => $category_id,
            'gender'      => $gender,
            'age_group'   => $age_group,
        ];

        return view('admin/products/all-product', array_merge($data, $this->sidebarData));
    }

    // =======================
    // ADD VIEW
    // =======================
    public function addProduct()
    {
        $data['categories'] = $this->commonModel->allFetchd('product_categories',['status' => 1]);

        $data['metatitle'] = "Add Products";
        return view('admin/products/add-product',array_merge($data, $this->sidebarData));
    }

    // =======================
    // CREATE
    // =======================
public function createProduct()
{
    helper(['text']);

    // ---------- SLUG ----------
    $slug = url_title($this->request->getPost('name'), '-', true);

    // ---------- VALIDATION (NO slug here) ----------
    $rules = [
        'name'        => 'required',
        'price'       => 'required|decimal',
        'category_ids.*'  => 'integer',
        'product_url' => 'required|valid_url',
        'status'      => 'required|in_list[0,1]',
    ];

    if (! $this->validate($rules)) {
        return redirect()->back()
            ->withInput()
            ->with('validation', $this->validator);
    }

    // ---------- CHECK DUPLICATE PRODUCT NAME / SLUG ----------
    $exists = $this->commonModel->fs('pp_products', ['slug' => $slug]);

    if ($exists) {
        return redirect()->back()
            ->withInput()
            ->with('error', 'Product already exists with this name. Please use a different name.');
    }

    // ---------- MAIN IMAGE ----------
    $mainImagePath = null;
    $file = $this->request->getFile('product_image');

    if ($file && $file->isValid()) {
        $newName   = $file->getRandomName();
        $localPath = 'uploads/products/' . $newName;

        $file->move('uploads/products', $newName);
        $this->s3->upload($localPath, 'uploads/products/' . $newName);
        @unlink($localPath);

        $mainImagePath = $newName;
    }

    // ---------- GALLERY IMAGES ----------
    $galleryPaths = [];
    $galleryFiles = $this->request->getFileMultiple('gallery_images');

    if ($galleryFiles) {
        foreach ($galleryFiles as $img) {
            if ($img->isValid()) {
                $name  = $img->getRandomName();
                $local = 'uploads/products/gallery/' . $name;

                $img->move('uploads/products/gallery', $name);
                $this->s3->upload($local, 'uploads/products/gallery/' . $name);
                @unlink($local);

                $galleryPaths[] = $name;
            }
        }
    }

    // ---------- FAQs ----------
    $faqs = json_encode([
        'question' => $this->request->getPost('faq_question'),
        'answer'   => $this->request->getPost('faq_answer'),
    ]);

    // ---------- SAVE ----------
    $data = [
        'category_id'    => $this->request->getPost('category_id'),
        'price'          => $this->request->getPost('price'),
        'name'           => $this->request->getPost('name'),
        'slug'           => $slug,
        'image'          => $mainImagePath,
        'description'    => $this->request->getPost('description'),
        'product_url'    => $this->request->getPost('product_url'),
        'faqs'           => $faqs,
        'gallery_images' => json_encode($galleryPaths),
        'gender'         => json_encode($this->request->getPost('gender') ?? []),
        'age_group'      => json_encode($this->request->getPost('age_group') ?? []),
        'status'         => $this->request->getPost('status'),
    ];

    $this->commonModel->insertData('pp_products', $data);
        $productId = $this->commonModel->db->insertID();
    $categoryIds = $this->request->getPost('category_ids');
    
    if (!empty($categoryIds)) {
        foreach ($categoryIds as $catId) {
            $this->commonModel->insertData('product_category_map', [
                'product_id'  => $productId,
                'category_id' => $catId
            ]);
        }
    }

    return redirect()->to(base_url('admin/products'))
        ->with('success', 'Product added successfully');
}


    // =======================
    // EDIT VIEW
    // =======================
   public function editProduct($id)
{
    $data['metatitle'] = "Edit Products";

    $data['det'] = $this->commonModel->fs('pp_products', ['id' => $id]);

    $data['categories'] = $this->commonModel->allFetchd(
        'product_categories',
        ['status' => 1]
    );

    // selected categories
    $selected = $this->commonModel->db
        ->table('product_category_map')
        ->select('category_id')
        ->where('product_id', $id)
        ->get()
        ->getResultArray();

    $data['selectedCategoryIds'] = array_column($selected, 'category_id');

    return view(
        'admin/products/edit-product',
        array_merge($data, $this->sidebarData)
    );
}



    // =======================
    // UPDATE
    // =======================
public function updateProduct()
{
    helper(['text']);

    $id  = $this->request->getPost('id');
    $old = $this->commonModel->fs('pp_products', ['id' => $id]);

    if (! $old) {
        return redirect()->to(base_url('admin/products'))
            ->with('error', 'Product not found');
    }

    // ---------- VALIDATION (NO slug here) ----------
    $rules = [
        'name'        => 'required',
        'category_ids.*'  => 'integer',
        'price'       => 'required|decimal',
        'product_url' => 'required|valid_url',
        'status'      => 'required|in_list[0,1]',
    ];

    if (! $this->validate($rules)) {
        return redirect()->back()
            ->withInput()
            ->with('validation', $this->validator);
    }

    // ---------- SLUG ----------
    $slug = url_title($this->request->getPost('name'), '-', true);

    // ---------- DUPLICATE SLUG CHECK (IGNORE CURRENT ID) ----------]
$exists = $this->commonModel
    ->db
    ->table('pp_products')
    ->where('slug', $slug)
    ->where('id !=', $id)
    ->get()
    ->getRow();
    

    if ($exists) {
        return redirect()->back()
            ->withInput()
            ->with('error', 'Another product already exists with this name. Please use a different name.');
    }

    // ---------- MAIN IMAGE ----------
    $mainImagePath = $old->image;
    $file = $this->request->getFile('product_image');

    if ($file && $file->isValid()) {

        if (!empty($old->image)) {
            $this->s3->deleteByName($old->image);
        }

        $newName   = $file->getRandomName();
        $localPath = 'uploads/products/' . $newName;

        $file->move('uploads/products', $newName);
        $this->s3->upload($localPath, 'uploads/products/' . $newName);
        @unlink($localPath);

        $mainImagePath = $newName;
    }

    // ---------- GALLERY ----------
    $existingGallery = json_decode($old->gallery_images ?? '[]', true);
    $newGallery = [];

    $galleryFiles = $this->request->getFileMultiple('gallery_images');
    if ($galleryFiles) {
        foreach ($galleryFiles as $img) {
            if ($img->isValid()) {
                $name  = $img->getRandomName();
                $local = 'uploads/products/gallery/' . $name;

                $img->move('uploads/products/gallery', $name);
                $this->s3->upload($local, 'uploads/products/gallery/' . $name);
                @unlink($local);

                $newGallery[] = $name;
            }
        }
    }

    $finalGallery = array_merge($existingGallery, $newGallery);

    // ---------- FAQs ----------
    $faqs = json_encode([
        'question' => $this->request->getPost('faq_question'),
        'answer'   => $this->request->getPost('faq_answer'),
    ]);

    // ---------- UPDATE ----------
    $data = [
        'category_id'    => $this->request->getPost('category_id'),
        'price'          => $this->request->getPost('price'),
        'name'           => $this->request->getPost('name'),
        'slug'           => $slug,
        'image'          => $mainImagePath,
        'description'    => $this->request->getPost('description'),
        'product_url'    => $this->request->getPost('product_url'),
        'faqs'           => $faqs,
        'gallery_images' => json_encode($finalGallery),
        'gender'         => json_encode($this->request->getPost('gender') ?? []),
        'age_group'      => json_encode($this->request->getPost('age_group') ?? []),
        'status'         => $this->request->getPost('status'),
    ];

    $this->commonModel->updateData('pp_products', $data, ['id' => $id]);
$categoryIds = $this->request->getPost('category_ids');

// delete old mappings
$this->commonModel->db
    ->table('product_category_map')
    ->where('product_id', $id)
    ->delete();

// insert new mappings
if (!empty($categoryIds)) {
    foreach ($categoryIds as $catId) {
        $this->commonModel->insertData('product_category_map', [
            'product_id'  => $id,
            'category_id' => $catId
        ]);
    }
}

    return redirect()->to(base_url('admin/products'))
        ->with('success', 'Product updated successfully');
}


    // =======================
    // DELETE PRODUCT
    // =======================
    public function deleteProduct()
    {
        $id  = $this->request->getPost('deleteId');
        $old = $this->commonModel->fs('pp_products', ['id' => $id]);

        // delete main image
        if ($old->image) {
            $this->s3->deleteByName($old->image);
        }

        // delete gallery
        $gallery = json_decode($old->gallery_images ?? '[]', true);
        foreach ($gallery as $img) {
            $this->s3->deleteByName($img);
        }

        $this->commonModel->deleteData('pp_products', ['id' => $id]);

        return redirect()->to(base_url('admin/products'))
            ->with('success', 'Product deleted');
    }

    // =======================
    // DELETE SINGLE GALLERY IMAGE
    // =======================
    public function deleteProductGalleryImage()
    {
        $id  = $this->request->getPost('product_id');
        $img = $this->request->getPost('image_name');

        $product = $this->commonModel->fs('pp_products', ['id' => $id]);
        $gallery = json_decode($product->gallery_images ?? '[]', true);

        if (($key = array_search($img, $gallery)) !== false) {
            unset($gallery[$key]);
            $this->s3->deleteByName($img);
        }

        $this->commonModel->updateData(
            'pp_products',
            ['gallery_images' => json_encode(array_values($gallery))],
            ['id' => $id]
        );

        return redirect()->back()->with('success', 'Gallery image deleted');
    }
    
    // All  products Enquiries
 public function allProductEnquiries()
{
    $data['metatitle'] = "All Product Enquiries";

    $data['alldata'] = $this->commonModel->db
        ->table('product_enquiries pe')
        ->select("
            pe.*,
            p.name AS product_name
        ")
        ->join('pp_products p', 'p.id = pe.product_id', 'left')
        ->orderBy('pe.created_at', 'DESC')
        ->get()
        ->getResult();

    return view('admin/products/product-enquiries', array_merge($data, $this->sidebarData));
}

public function deleteProductEnquiry()
{
    $id = $this->request->getPost('deleteId');

    if (empty($id)) {
        return redirect()->back()
            ->with('error', 'Invalid enquiry ID');
    }

    // Optional: check if enquiry exists
    $enquiry = $this->commonModel->fs('product_enquiries', ['id' => $id]);

    if (!$enquiry) {
        return redirect()->back()
            ->with('error', 'Enquiry not found');
    }

    $this->commonModel->deleteData('product_enquiries', ['id' => $id]);

    return redirect()->to(base_url('admin/product-enquiries'))
        ->with('success', 'Product enquiry deleted successfully');
}


    
}
