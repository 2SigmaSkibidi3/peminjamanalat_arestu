# Color Palette Update - Comprehensive Replacement List

## Color Mapping Reference
- `#667eea` → `#8B6F47` (tan)
- `#764ba2` → `#1a1a1a` (dark)
- `#27ae60` → `#a0826d` (light tan)
- `#229954` → `#8B6F47` (tan)
- `#f39c12` → `#d4a574` (light tan)
- `#d68910` → `#c2956d` (tan)
- `#e74c3c` → `#c2956d` (tan)
- `#c0392b` → `#8B6F47` (tan)
- `#3498db` → `#8B6F47` (tan)
- `#2980b9` → `#1a1a1a` (dark)
- `rgba(102, 126, 234, ...)` → `rgba(139, 111, 71, ...)` (tan with same alpha)
- `background-color: #f8f9fa` → `background-color: #FFFBF7` (cream)
- Font-family: `-apple-system, ...` → `'Inter', -apple-system, ...`

---

## File-by-File Replacements

### 1. [resources/views/layouts/app.blade.php](resources/views/layouts/app.blade.php)

**Line 229**: Danger button styling
- OLD: `background: #e74c3c;`
- NEW: `background: #c2956d;`

**Line 235**: Danger button hover
- OLD: `background: #c0392b;`
- NEW: `background: #8B6F47;`

**Line 319**: Logout button link color
- OLD: `style="color: #e74c3c;"`
- NEW: `style="color: #c2956d;"`

---

### 2. [resources/views/auth/login.blade.php](resources/views/auth/login.blade.php)

**Line 15**: Background gradient (appears twice on same line)
- OLD: `background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);`
- NEW: `background: linear-gradient(135deg, #8B6F47 0%, #1a1a1a 100%);`

**Line 20**: Font family
- OLD: `font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;`
- NEW: `font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;`

**Additional gradient instances in this file**:
- All instances of `background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);` need to be replaced with `background: linear-gradient(135deg, #8B6F47 0%, #1a1a1a 100%);`

---

### 3. [resources/views/auth/register.blade.php](resources/views/auth/register.blade.php)

**Line 15**: Background gradient
- OLD: `background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);`
- NEW: `background: linear-gradient(135deg, #8B6F47 0%, #1a1a1a 100%);`

**Line 20**: Font family
- OLD: `font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;`
- NEW: `font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;`

**Additional gradient instances**:
- All instances of `background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);` need replacement

---

### 4. [resources/views/auth/forgot-password.blade.php](resources/views/auth/forgot-password.blade.php)

**Line 11**: Combined inline style (all in one line)
- OLD: `body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; }`
- NEW: `body { font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; background: linear-gradient(135deg, #8B6F47 0%, #1a1a1a 100%); min-height: 100vh; display: flex; align-items: center; }`

**Additional color replacements in same file**:
- `.card-header` background: `linear-gradient(135deg, #667eea 0%, #764ba2 100%)` → `linear-gradient(135deg, #8B6F47 0%, #1a1a1a 100%)`
- `.form-control:focus` border-color: `#667eea` → `#8B6F47`
- `.form-control:focus` box-shadow: `rgba(102, 126, 234, 0.1)` → `rgba(139, 111, 71, 0.1)`
- `.btn-primary` background: `linear-gradient(135deg, #667eea 0%, #764ba2 100%)` → `linear-gradient(135deg, #8B6F47 0%, #1a1a1a 100%)`
- `.btn-primary:hover` box-shadow: `rgba(102, 126, 234, 0.3)` → `rgba(139, 111, 71, 0.3)`

---

### 5. [resources/views/auth/reset-password.blade.php](resources/views/auth/reset-password.blade.php)

**Line 11**: Combined inline style
- OLD: `body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; }`
- NEW: `body { font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; background: linear-gradient(135deg, #8B6F47 0%, #1a1a1a 100%); min-height: 100vh; display: flex; align-items: center; }`

**Additional color replacements**:
- `.card-header` background, `.form-control:focus`, `.btn-primary`, box-shadows (same as forgot-password.blade.php)

---

### 6. [resources/views/auth/confirm-password.blade.php](resources/views/auth/confirm-password.blade.php)

**Line 11**: Combined inline style
- OLD: `body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; }`
- NEW: `body { font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; background: linear-gradient(135deg, #8B6F47 0%, #1a1a1a 100%); min-height: 100vh; display: flex; align-items: center; }`

**Additional color replacements**: Same pattern as other auth files

---

### 7. [resources/views/auth/verify-email.blade.php](resources/views/auth/verify-email.blade.php)

**Line 11**: Combined inline style
- OLD: `body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; }`
- NEW: `body { font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; background: linear-gradient(135deg, #8B6F47 0%, #1a1a1a 100%); min-height: 100vh; display: flex; align-items: center; }`

**Additional color replacements**: Same pattern as other auth files

---

### 8. [resources/views/auth/two-factor-challenge.blade.php](resources/views/auth/two-factor-challenge.blade.php)

**Line 12**: Combined inline style
- OLD: `body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; }`
- NEW: `body { font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; background: linear-gradient(135deg, #8B6F47 0%, #1a1a1a 100%); min-height: 100vh; display: flex; align-items: center; }`

**Additional color replacements**:
- `.card-header` background
- `.form-control:focus` (border-color and box-shadow)
- `.btn-primary` (background and hover box-shadow)
- `.toggle-link` color: `#667eea` → `#8B6F47`
- `.toggle-link:hover` color: `#5568d3` → `#7a6c4a` (proportional darker shade of new tan)

---

### 9. [resources/views/dashboard.blade.php](resources/views/dashboard.blade.php)

**Line 146**: Activity icon color
- OLD: `color: #667eea;`
- NEW: `color: #8B6F47;`

**Line 181**: Logout button hover color
- OLD: `color: #667eea;`
- NEW: `color: #8B6F47;`

---

### 10. [resources/views/peminjaman/index.blade.php](resources/views/peminjaman/index.blade.php)

**Line 26**: Alat list background
- OLD: `background: #f8f9fa;`
- NEW: `background: #FFFBF7;`

**Line 117**: Modal header gradient (appears twice in one line)
- OLD: `style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;"`
- NEW: `style="background: linear-gradient(135deg, #8B6F47 0%, #1a1a1a 100%); color: white;"`

---

### 11. [resources/views/peminjaman/create.blade.php](resources/views/peminjaman/create.blade.php)

**Line 19**: Section title border
- OLD: `border-bottom: 3px solid #3498db;`
- NEW: `border-bottom: 3px solid #8B6F47;`

**Line 22**: Alat item background
- OLD: `background: #f8f9fa;`
- NEW: `background: #FFFBF7;`

---

### 12. [resources/views/peminjam/dashboard.blade.php](resources/views/peminjam/dashboard.blade.php)

**Line 65**: Pending loans gradient bar (appears twice)
- OLD: `background: linear-gradient(135deg, #f39c12 0%, #d68910 100%);`
- NEW: `background: linear-gradient(135deg, #d4a574 0%, #c2956d 100%);`

**Line 67**: Pending loans number gradient text (appears twice in one line with multiple properties)
- OLD: `background: linear-gradient(135deg, #f39c12 0%, #d68910 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;`
- NEW: `background: linear-gradient(135deg, #d4a574 0%, #c2956d 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;`

**Line 76**: Completed loans gradient bar (appears twice)
- OLD: `background: linear-gradient(135deg, #27ae60 0%, #229954 100%);`
- NEW: `background: linear-gradient(135deg, #a0826d 0%, #8B6F47 100%);`

**Line 78**: Completed loans number gradient text (appears twice in one line)
- OLD: `background: linear-gradient(135deg, #27ae60 0%, #229954 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;`
- NEW: `background: linear-gradient(135deg, #a0826d 0%, #8B6F47 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;`

---

### 13. [resources/views/peminjam/daftar-pengembalian.blade.php](resources/views/peminjam/daftar-pengembalian.blade.php)

**Line 82**: Table hover background
- OLD: `background-color: #f8f9fa !important;`
- NEW: `background-color: #FFFBF7 !important;`

---

### 14. [resources/views/policy.blade.php](resources/views/policy.blade.php)

**Line 78**: Back button hover shadow
- OLD: `box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);`
- NEW: `box-shadow: 0 5px 20px rgba(139, 111, 71, 0.4);`

**Line 18**: Font family (if not already updated)
- OLD: `font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;`
- NEW: `font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;` (Already correct)

---

### 15. [resources/views/terms.blade.php](resources/views/terms.blade.php)

**Line 78**: Back button hover shadow
- OLD: `box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);`
- NEW: `box-shadow: 0 5px 20px rgba(139, 111, 71, 0.4);`

**Line 18**: Font family (Already correct)
- Already has: `font-family: 'Inter', -apple-system, ...`

---

### 16. [resources/views/admin/log-aktivitas/index.blade.php](resources/views/admin/log-aktivitas/index.blade.php)

**Line 58**: Table hover background
- OLD: `background-color: #f8f9fa !important;`
- NEW: `background-color: #FFFBF7 !important;`

---

### 17. [resources/views/welcome.blade.php](resources/views/welcome.blade.php)

**Line 16**: Font family (Already correct)
- Already has: `font-family: 'Inter', -apple-system, ...`

---

## Summary Statistics

- **Total files to update**: 17 files
- **Total color replacements needed**: ~50+ instances
- **Primary colors being replaced**: 10 distinct old colors
- **Key changes**:
  - Purple gradient (#667eea → #8B6F47, #764ba2 → #1a1a1a)
  - Orange gradient (#f39c12 → #d4a574, #d68910 → #c2956d)
  - Green gradient (#27ae60 → #a0826d, #229954 → #8B6F47)
  - Red shades (#e74c3c → #c2956d, #c0392b → #8B6F47)
  - Blue shades (#3498db → #8B6F47, #2980b9 → #1a1a1a)
  - Background cream (#f8f9fa → #FFFBF7)
  - Font family addition (Inter)
