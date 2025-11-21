# Blog URL Update

## Problem
The blog posts were showing URLs like:
```
http://127.0.0.1:8000/news-detail/blogs/test-5
```

The user wanted to remove the "news-detail" part for blog posts while keeping changes minimal.

## Solution

### 1. Added New Route
In `routes/site.php`, added a new route for blogs:
```php
// Special route for blogs to remove news-detail prefix
Route::get('blogs/{slug}', 'HomeController@getNewsDetail')->name('blogs.detail');
```

### 2. Modified Controller Method
In `app/Http/Controllers/Site/HomeController.php`, modified the `getNewsDetail` method to handle both cases:
```php
public function getNewsDetail($category_slug, $slug = null)
{
    try{
        // Handle the case when only one parameter is passed (for blogs route)
        if ($slug === null) {
            $slug = $category_slug;
            $category_slug = 'blogs'; // Default to blogs category
        }
        
        // ... rest of the method remains the same
    }
    catch (\Exception $e) {
        \Log::error($e->getMessage());
        return $e->getMessage();
    }
}
```

### 3. Added Helper Function
In `app/Helpers/helpers.php`, added a helper function to generate the appropriate URL:
```php
function getPostRoute($categorySlug, $postSlug)
{
    // If the category is 'blogs', use the blogs.detail route
    if ($categorySlug === 'blogs') {
        return route('blogs.detail', ['slug' => $postSlug]);
    }
    
    // Otherwise, use the regular news.detail route
    return route('news.detail', ['category' => $categorySlug, 'slug' => $postSlug]);
}
```

## Usage

### For Blog Posts
Now blog posts will have URLs like:
```
http://127.0.0.1:8000/blogs/test-5
```

### For Other Categories
Other categories will continue to use the original format:
```
http://127.0.0.1:8000/news-detail/technology/test-5
```

### In Views
To use the helper function in your views, replace:
```php
{{ route('news.detail', ['category' => $post->category->slug, 'slug' => $post->slug]) }}
```

With:
```php
{{ getPostRoute($post->category->slug, $post->slug) }}
```

## Benefits
1. **Minimal Changes**: Only added one route and modified one method
2. **Backward Compatible**: Existing URLs still work
3. **Automatic Detection**: The helper function automatically detects blog posts and uses the appropriate route
4. **Easy to Use**: Simple helper function that can be used anywhere in the application

## Testing
After implementing these changes:
1. Clear route cache: `php artisan route:clear`
2. Clear application cache: `php artisan cache:clear`
3. Clear view cache: `php artisan view:clear`
4. Test blog URLs: `http://127.0.0.1:8000/blogs/test-5`
5. Test other category URLs: `http://127.0.0.1:8000/news-detail/technology/test-5`

## Updated Files
The following files were updated to use the new helper function:
1. `resources/views/site/pages/blogs_page.blade.php` - All blog post links
2. `resources/views/site/pages/category_posts_new.blade.php` - Blog category page links

## Article Heading Display Changes (Latest Update)

### Problem
Article headings were being truncated to only 1 line with ellipses, making it difficult for users to read the full titles.

### Solution
Modified CSS and template files to show 2-3 lines for article headings instead of just 1 line.

### Files Modified for Article Heading Display:

#### CSS Files:
1. **`public/css/style-inp.css`** - Main CSS file
   - Changed `.secondary_title a` from `-webkit-line-clamp: 1` to `-webkit-line-clamp: 2`
   - Changed `.secondary_title_grid` from `-webkit-line-clamp: 1` to `-webkit-line-clamp: 2`
   - Changed `.latest_news_block .latest_news_content .title` from `-webkit-line-clamp: 1` to `-webkit-line-clamp: 2`
   - Changed `.related_news_block .related_news_content .title` from `-webkit-line-clamp: 2` to `-webkit-line-clamp: 3`
   - Changed `.mega_menu .mega_menu_items .news_title a` from `-webkit-line-clamp: 2` to `-webkit-line-clamp: 3`
   - Updated min-height values to accommodate multiple lines

2. **`public/css/style-urdu-inp.css`** - Urdu version CSS
   - Changed `.secondary_title a` from `-webkit-line-clamp: 1` to `-webkit-line-clamp: 2`
   - Changed `.secondary_title_grid` from `-webkit-line-clamp: 1` to `-webkit-line-clamp: 2`
   - Changed `.latest_news_block .latest_news_content .title` from `-webkit-line-clamp: 1` to `-webkit-line-clamp: 2`
   - Updated min-height values

3. **`public/css/style-urdu-inp copy.css`** - Copy of Urdu CSS
   - Changed `.secondary_title a` from `-webkit-line-clamp: 2` to `-webkit-line-clamp: 3`
   - Changed `.secondary_title_grid` from `-webkit-line-clamp: 2` to `-webkit-line-clamp: 3`
   - Changed `.latest_news_block .latest_news_content .title` from `-webkit-line-clamp: 2` to `-webkit-line-clamp: 3`
   - Updated min-height values

4. **`public/css/style_media.css`** - Media queries
   - Updated responsive styles for article headings
   - Changed banner title styles from `-webkit-line-clamp: 1` to `-webkit-line-clamp: 2`
   - Updated min-height values for mobile responsiveness

5. **`public/css/style_urdu_media.css`** - Urdu media queries
   - Updated banner title styles from `-webkit-line-clamp: 1` to `-webkit-line-clamp: 2`

#### Template Files:
1. **`resources/views/site/partials/home/primary/style_1.blade.php`**
   - Changed inline style from `-webkit-line-clamp:1` to `-webkit-line-clamp:2`

2. **`resources/views/site/partials/home/primary/style_4.blade.php`**
   - Changed inline style from `-webkit-line-clamp:1` to `-webkit-line-clamp:2`

3. **`resources/views/site/pages/category_posts_new.blade.php`**
   - Changed inline style from `-webkit-line-clamp: 2` to `-webkit-line-clamp: 3`
   - Increased character limit from 80 to 120 for better display
   - Updated responsive CSS to show 3 lines with proper min-height

### Changes Made:
- **Main article headings**: Changed from 1 line to 2 lines
- **Grid article headings**: Changed from 1 line to 2-3 lines
- **Latest news headings**: Changed from 1 line to 2-3 lines
- **Banner headings**: Changed from 1 line to 2-3 lines
- **Related news headings**: Changed from 2 lines to 3 lines
- **Mega menu headings**: Changed from 2 lines to 3 lines
- **Category page headings**: Changed from 2 lines to 3 lines

### Benefits:
1. **Better Readability**: Users can now see more of the article title without clicking
2. **Improved UX**: Less truncation means users can better understand what the article is about
3. **Consistent Design**: All article headings now show 2-3 lines consistently across the website
4. **Responsive Design**: Changes work across all device sizes

### Testing:
After implementing these changes:
1. Clear browser cache
2. Test on different screen sizes
3. Verify that article headings show 2-3 lines instead of being truncated
4. Check that the design remains consistent and doesn't break layouts

## Verification
To verify the changes are working:
1. Visit the blogs category page: `http://127.0.0.1:8000/category/blogs`
2. Click on any blog post link
3. The URL should now be: `http://127.0.0.1:8000/blogs/post-slug` instead of `http://127.0.0.1:8000/news-detail/blogs/post-slug`
