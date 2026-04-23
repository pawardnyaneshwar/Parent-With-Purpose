<?php

function make_slug($string)
{
    $slug = strtolower(trim($string));
    $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
    $slug = preg_replace('/-+/', '-', $slug);
    return trim($slug, '-');
}



// this function at the top of BOTH views (category and subcategory)

// Add this at the TOP of ALL three views

if (!function_exists('getBlogHierarchy')) {
    function getBlogHierarchy($blog, $category, $menuSlug, $db = null, $allSubLevels = []) {
        $hierarchy = [];
        
        // Get blog's subcategory ID
        $blogSubId = null;
        if (isset($blog->subcategory_id)) {
            $blogSubId = $blog->subcategory_id;
        } elseif (isset($blog->sub_category_slug) && $db) {
            // If we have slug but not ID, get ID from slug
            $sub = $db->table('pp_subcategories')
                ->where('slug', $blog->sub_category_slug)
                ->get()
                ->getRow();
            $blogSubId = $sub ? $sub->id : null;
        }
        
        // If blog has subcategory
        if ($blogSubId && $db) {
            // Get the subcategory
            $currentSub = $db->table('pp_subcategories')
                ->where('id', $blogSubId)
                ->get()
                ->getRow();
            
            if ($currentSub) {
                // Add current subcategory (BLUE)
                $hierarchy[] = [
                    'name' => $currentSub->name,
                    'slug' => $currentSub->slug,
                    'color' => 'bg-[#1a99ee]',
                    'url' => base_url($menuSlug . '/' . $category->slug . '/' . $currentSub->slug),
                    'type' => 'current'
                ];
                
                // Get parent if exists
                $parents = !empty($currentSub->parent_sub_id) ? json_decode($currentSub->parent_sub_id, true) : [0];
                if (!is_array($parents)) {
                    $parents = [$currentSub->parent_sub_id];
                }
                $firstParentId = $parents[0] ?? 0;

                if ($firstParentId != 0) {
                    $parent = $db->table('pp_subcategories')
                        ->where('id', $firstParentId)
                        ->get()
                        ->getRow();
                    
                    if ($parent) {
                        // Add parent (YELLOW)
                        array_unshift($hierarchy, [
                            'name' => $parent->name,
                            'slug' => $parent->slug,
                            'color' => 'bg-[#FEE253]',
                            'url' => base_url($menuSlug . '/' . $category->slug . '/' . $parent->slug),
                            'type' => 'parent'
                        ]);
                    }
                }
            }
        }
        
        // Always add main category (YELLOW)
        $hierarchy[] = [
            'name' => $category->name,
            'slug' => $category->slug,
            'color' => 'bg-[#FEE253]',
            'url' => base_url($menuSlug . '/' . $category->slug),
            'type' => 'category'
        ];
        
        return $hierarchy;
    }
    
    
    function buildSubcategoryPath($subcategoryId)
{
    if (!$subcategoryId) return [];

    $db = \Config\Database::connect();
    $path = [];

    while ($subcategoryId) {
        $row = $db->table('pp_subcategories')
            ->select('id, slug, parent_sub_id')
            ->where('id', $subcategoryId)
            ->get()
            ->getRow();

        if (!$row) break;

        array_unshift($path, $row->slug);
        
        $parents = !empty($row->parent_sub_id) ? json_decode($row->parent_sub_id, true) : [0];
        if (!is_array($parents)) {
            $parents = [$row->parent_sub_id];
        }
        $subcategoryId = $parents[0] ?? 0;
        
        if ($subcategoryId == 0) {
            $subcategoryId = null;
        }
    }

    return $path;
}
function blogThumb($blog)
{
    $s3Base = rtrim(getenv('AWS_S3_URL'), '/');

    /* =========================
       IMAGE BLOG
    ========================= */
    if ($blog->content_type === 'image' && !empty($blog->media_url)) {
        return $s3Base . '/uploads/blogs/' . $blog->media_url;
    }

    /* =========================
       AUDIO BLOG (SPOTIFY)
    ========================= */
    if ($blog->content_type === 'audio' && !empty($blog->spotify_thumbnail)) {
        return $blog->spotify_thumbnail;
    }

    /* =========================
       VIDEO BLOG
    ========================= */
    if ($blog->content_type === 'video' && !empty($blog->media_url)) {

        $url = $blog->media_url;

        // ▶️ YouTube
        if (strpos($url, 'youtube.com') !== false || strpos($url, 'youtu.be') !== false) {
            preg_match(
                '%(?:youtube\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i',
                $url,
                $match
            );
            if (!empty($match[1])) {
                return "https://img.youtube.com/vi/{$match[1]}/hqdefault.jpg";
            }
        }

        // ▶️ Vimeo
        if (strpos($url, 'vimeo.com') !== false) {
            $vimeoId = (int) substr(parse_url($url, PHP_URL_PATH), 1);
            if ($vimeoId) {
                $api = "https://vimeo.com/api/v2/video/{$vimeoId}.json";
                $json = @file_get_contents($api);
                if ($json) {
                    $data = json_decode($json, true);
                    return $data[0]['thumbnail_large'] ?? base_url('public/images/video-fallback.png');
                }
            }
        }

        // ▶️ Uploaded video (no poster stored)
        return base_url('public/images/video-fallback.png');
    }

    /* =========================
       FALLBACK
    ========================= */
    return $s3Base.'/uploads/blogs/default-blog.png';
}

}
?>