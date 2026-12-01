# Báo cáo tối ưu hiệu năng An Tâm Pharmacy

## Đợt 2b: tối ưu riêng cho `php artisan serve`

Người dùng đo bằng DevTools (Lighthouse Mobile, `http://localhost:8000/`, có tiện ích Chrome) được Performance **70** sau đợt 2. Đợt này nhắm vào `php artisan serve`.

### Thay đổi

| # | File | Thay đổi | Kết quả đo |
| --- | --- | --- | --- |
| 2b.1 | `C:\xampp\php\php.ini` (ngoài dự án, bản sao lưu: `php.ini.bak-before-opcache`) | Thêm khối `[opcache]`: `zend_extension=opcache`, `opcache.enable=1`, `opcache.enable_cli=1`, `revalidate_freq=2`, `jit=disable` | TTFB HTML trên `artisan serve` giảm từ 598–619 ms xuống 87 ms (trung vị 7 vòng). Tệp tĩnh không còn chờ khoảng 600 ms sau PHP. |
| 2b.2 | `app/Http/Middleware/CompressHtmlResponse.php` (mới), `bootstrap/app.php` | Middleware trong nhóm `web`. Nén gzip phản hồi `text/html` lớn hơn 1 KB khi trình duyệt gửi `Accept-Encoding: gzip` và phản hồi chưa có `Content-Encoding`. Thêm `Vary: Accept-Encoding`, giữ `Cache-Control: no-cache, private`. Không đụng JSON, file tải về hay stream. Apache không nén lại vì phản hồi đã có `Content-Encoding`. | HTML trang chủ còn 11 KB thay vì 77 KB. Lighthouse không còn báo "No compression applied". |
| 2b.3 | `tests/Feature/HtmlCompressionTest.php` (mới) | Kiểm tra HTML được nén khi trình duyệt chấp nhận gzip, giải nén ra đúng trang, không nén khi trình duyệt không gửi `Accept-Encoding`, và không nén JSON. | `php artisan test`: **128/128 đạt** (1.845 xác nhận). |

### Kết quả trên `php artisan serve`

Lighthouse CLI 13.6.0 Mobile, Chrome 158 headless, `--disable-gpu`. Hai đợt đo cùng một mã nguồn, ở hai thời điểm máy chạy nền khác nhau:

| Đợt đo | Các lượt | Trung vị | FCP | LCP | TBT | SI | Dung lượng tải |
| --- | --- | ---: | ---: | ---: | ---: | ---: | ---: |
| Trước 2b (chưa OPcache, chưa nén HTML) | 77 / 68 / 72 | 72 | 2,03 s | 3,39 s | 584 ms | 2,70 s | 712 KB |
| Sau 2b, lần 1 | 84 / 76 / 66 | **76** | 1,28 s | 3,92 s | 420 ms | 1,53 s | 648 KB |
| Sau 2b, lần 2 (máy bận hơn) | 73 / 65 / 65 / 71 / 64 | 65 | 0,98 s | 3,70 s | 958 ms | 2,07 s | 648 KB |

FCP, SI và dung lượng tốt lên rõ. TBT dao động 264–1.292 ms với cùng một mã nguồn, nên Performance trên máy này lên xuống từ 64 đến 84. Accessibility, Best Practices và SEO đều 100, CLS 0.

### Đã thử và gỡ trong đợt 2b

- **`font-display: optional` cho Inter thường kèm preload:** trung vị 70, TBT 840 ms, không tốt hơn. Cách này còn có thể hiện font dự phòng suốt lần xem đầu khi mạng chậm, nên đã gỡ.
- **Bỏ `catalog.css`, `sale.css`, `transactions.css` khỏi bundle trang chủ:** CSS giảm từ 154 KB xuống 110 KB nhưng LCP vẫn 4,07 s, trung vị 71. Mức lợi không vượt được độ dao động, mà phải chuyển các quy tắc `.ajax-feedback`, `.home-section`, `.product-image-fallback` để giữ cascade. Chỉ là thí nghiệm, đã khôi phục.
- **`content-visibility: auto` với kích thước đo theo từng breakpoint cho các khối dưới màn hình đầu:** dung lượng tải giảm 88 KB vì ảnh lazy trong khối bị bỏ qua không tải sớm. Nhưng trung vị là 69, ảnh chụp toàn trang không còn dùng để so được, và vẫn có rủi ro với chiều cao trang và anchor. Đã gỡ.

### Vì sao `artisan serve` khó ổn định ≥ 80

- **CSS 154 KB không được nén** vì PHP built-in server tự phục vụ tệp tĩnh, không qua Laravel. Lighthouse ước CSS chặn hiển thị 907 ms trên `artisan serve`, so với 308 ms trên Apache có gzip.
- **Máy chủ chỉ xử lý một request mỗi lúc** (PHP built-in server không hỗ trợ `PHP_CLI_SERVER_WORKERS` trên Windows).
- **TBT phụ thuộc tải CPU của máy.** Lượt layout lại khi Inter tải xong mất 120–220 ms ngay sau FCP. Lighthouse nhân thời gian CPU lên 4 lần, nên chênh vài chục ms trên máy đã kéo điểm lên xuống.
- **Ảnh chụp của người dùng có cảnh báo tiện ích Chrome và IndexedDB.** Nên đo lại trong cửa sổ ẩn danh, và tắt bớt ứng dụng nặng đang chạy.

Để đạt ≥ 80 ổn định, dùng Apache của XAMPP như mục 6 của đợt 2. Cùng mã nguồn đó cho trung vị 87.

### Hoàn tác đợt 2b

- **OPcache:** chép `C:\xampp\php\php.ini.bak-before-opcache` đè lại `php.ini`, hoặc xóa khối `[opcache]` ở cuối file.
- **Nén HTML:** xóa `CompressHtmlResponse::class` và dòng `use` tương ứng trong `bootstrap/app.php`, rồi xóa `app/Http/Middleware/CompressHtmlResponse.php` và `tests/Feature/HtmlCompressionTest.php`.

## Đợt 2: chẩn đoán trace, layout, font và máy chủ

### Kết quả chính

Mục tiêu Performance ≥ 80 đạt khi trang chạy trên Apache có OPcache và gzip. Ba lượt Lighthouse Mobile của bản cuối cho **87, 96 và 74**, trung vị **87**. Accessibility, Best Practices và SEO đều 100, CLS 0. Các lượt này chạy Chrome headless với cờ `--disable-gpu` (lý do ở mục 2).

Với `php artisan serve`, bản cuối đạt trung vị **72** ở cùng cấu hình đo. Máy chủ này không nén CSS, HTML và không có OPcache, nên LCP còn khoảng 3,4 s. Muốn đạt ≥ 80, chạy trang qua Apache như mục 6.

Tất cả số Performance trong báo cáo đều do Lighthouse CLI đo trên máy này, trừ khi ghi rõ là số DevTools do người dùng cung cấp.

| Cấu hình đo (Lighthouse CLI 13.6.0, Mobile, `--disable-gpu`) | Performance trung vị | FCP | LCP | TBT | SI | Dung lượng tải |
| --- | ---: | ---: | ---: | ---: | ---: | ---: |
| Bản cũ 2bf60ad, `artisan serve` | 58 | 1,82 s | 28,67 s | 572 ms | 3,45 s | 12.519 KB |
| Trước đợt này (sau đợt 1), `artisan serve` | 56 | 1,74 s | 5,21 s | 1.111 ms | 2,84 s | 856 KB |
| **Bản cuối, `artisan serve`** | **72** | 2,03 s | 3,39 s | 584 ms | 2,70 s | 712 KB |
| Trước đợt này, Apache + OPcache + gzip | 68 | 1,64 s | 4,59 s | 581 ms | 1,98 s | 733 KB |
| **Bản cuối, Apache + OPcache + gzip** | **87** | 1,19 s | 1,75 s | 221 ms | 1,47 s | 525 KB |

Dòng "Trước đợt này" đã gồm hai thay đổi JavaScript nhỏ ở mục 3.1 và 3.2. Hai thay đổi này tác động dưới 10 ms thời gian main thread. Phần còn lại của khác biệt đến từ font italic (mục 3.3) và gzip HTML (mục 3.4).

### 1. Môi trường và cách đo

- Máy chủ ban đầu: cổng 8000 không chạy gì. Đã chạy `php artisan serve --host=127.0.0.1 --port=8000` (PHP 8.2.12 của XAMPP, không nạp OPcache). Không có `public/hot`, nên Laravel dùng manifest của bản build production. Manifest mới hơn mọi file nguồn lúc bắt đầu đo.
- Lighthouse CLI 13.6.0, Chrome 158.0.8127.38 headless. Mobile Navigation, viewport 412 × 823, throttling `simulate` (mặc định: RTT 150 ms, 1,6 Mbps, CPU ×4). Mỗi lượt tải mới, xóa cache và storage. URL `http://localhost:<cổng>/`.
- Cấu hình A là mặc định. Cấu hình B thêm `--chrome-flags=--disable-gpu`, mọi thông số khác giữ nguyên.
- Trace có JS sampling dùng thêm các category `disabled-by-default-v8.cpu_profiler`, `disabled-by-default-devtools.timeline.invalidationTracking`, `blink`, `fonts`, `v8`, `toplevel`, `blink.resource`. Các trace đối chiếu có sampling đều dùng cùng danh sách này.
- Báo cáo JSON và trace nằm ở `%TEMP%\g10perf\lh\` (`<nhãn>-<lượt>.report.json`, `<nhãn>-<lượt>.report-0.trace.json`). Script đo nằm ở `%TEMP%\g10perf\tools\`.
- Máy đo còn chạy Chrome, Discord và ChatGPT của người dùng, nên số giữa các lượt dao động.

### 2. Nguyên nhân đã xác nhận

**2.1. Ở cấu hình A, khoảng 10 s TBT đến từ Chrome headless.** Trace có sampling cho thấy một tác vụ main thread kéo dài 1,3–2,8 s, trong đó khoảng 73% mẫu CPU ở trạng thái `(idle)`. Tác vụ này được đăng từ `third_party/blink/renderer/platform/widget/widget_base.cc` (`Shutdown`, trễ 1 s). Đó là bước tắt widget của trang `about:blank` trước khi điều hướng: nó chờ luồng compositor dừng, trong khi `VizCompositorThread` của tiến trình GPU bận khoảng 1,8 s với một tin nhắn `viz.mojom.FrameSinkManager`. Với cờ `--disable-gpu`, nhóm "Other" giảm từ khoảng 10.000 ms xuống khoảng 900 ms và FCP quan sát từ khoảng 4 s xuống 0,6–0,7 s. Trang tối giản `/up` không có tác vụ này. Ở cấu hình A, điểm dừng quanh 41–55 dù trang thay đổi, nên các so sánh A/B về trang dùng cấu hình B. Trace DevTools của người dùng (`Test-lan-1.json`) không có tác vụ 1–2 s kiểu này.

**2.2. TTFB cao do không có OPcache và `artisan serve` chỉ xử lý một request mỗi lúc.** Đo bằng script profiling chạy riêng, không sửa code:

| Phần | Lần đầu trong tiến trình (giống mỗi request khi không có OPcache) | Khi đã nạp sẵn |
| --- | ---: | ---: |
| Autoload và tạo app | 146 ms | khoảng 1 ms |
| Khởi động kernel đến khi khớp route | 257 ms | 24–36 ms |
| HomeController và truy vấn | 113 ms | 19–40 ms |
| Render Blade (gồm view composer của header) | 67 ms | 35–40 ms |
| Tổng thời gian truy vấn DB | 12,4 ms (9 truy vấn) | 11–31 ms |

Đo bằng HTTP trên loopback, 7 vòng, trung vị:

| Máy chủ | TTFB HTML | CSS và first.webp khi tải song song với HTML | Nén | Cache-Control tệp tĩnh |
| --- | ---: | ---: | --- | --- |
| `artisan serve` | 598–619 ms | khoảng 616 ms (xếp hàng sau PHP) | không | không có |
| `php -S` + OPcache | 79–80 ms | khoảng 83 ms | không | không có |
| Apache 2.4.58 + mod_php + OPcache | 77 ms | 6–14 ms | gzip (CSS 154 KB → 30,8 KB) | `public, max-age=86400` |

Mức chờ khoảng 640 ms của CSS và ảnh LCP trong trace của người dùng chính là thời gian tệp tĩnh xếp hàng sau request PHP trên `artisan serve`. HTML vẫn giữ `Cache-Control: no-cache, private` trên cả ba máy chủ.

**2.3. Các lượt layout lớn là định hình lại chữ khi font tải xong.** Trace có sampling cho thấy lượt layout đầu tiên (290 ms, 867 đối tượng) gồm `InlineNode::ShapeTextIncludingFirstLine` 174 ms (229 lần) và `FontCache::GetFontPlatformData` 88 ms. Phần còn lại là tạo typeface của font dự phòng (Arial 1 MB, 17 lần). Mỗi file font web tải xong làm toàn bộ chữ được layout lại ("Fonts changed", 868 đối tượng). Font thường mất 160–400 ms mỗi lần, font italic 27–75 ms. Thời gian layout không tỉ lệ với số đối tượng mà chủ yếu do tạo font và định hình chữ.

**2.4. Chỉ một phần tử dùng Inter italic.** Đó là `span.home-offers-badge` ("HOT SALE", weight 900, Flash Sale, top 777 px ở mobile). Kiểm tra computed style toàn trang, kể cả `::before`, `::after` và `::marker`, ở 412 px và 1440 px. Rendered Fonts chỉ ghi 7 glyph `InterVariableItalic-Text-Black-Italic`. Trang vẫn tải cả file italic 160 KB cho 7 glyph này.

**2.5. Forced reflow 74 ms trong `pageshow`.** Trace của người dùng và trace CLI đều ghi `Layout` 882/882 với stack `t@page-controls-*.js` khi đọc `window.scrollY`.

**2.6. Vì sao điểm DevTools tụt từ 64 xuống 46.** Đo bản 2bf60ad trong một bản sao riêng (`git archive`, có vendor riêng, cổng 8003, cùng DB), kết quả trung vị cấu hình B là 58. Trong bản cũ, font 740 KB tải xong ở khoảng 3,7 s nên lượt layout lại diễn ra muộn. TBT của bản cũ thấp hơn bản sau đợt 1 (572 ms so với 1.111 ms). Ở bản sau đợt 1, FCP đến sớm hơn và lượt layout lại do font rơi vào khoảng sau FCP, nên được tính vào TBT. Bản này chưa tái tạo đúng 64 và TBT 0 vì khác Chrome, máy và cấu hình DevTools của người dùng.

### 3. Thay đổi

**3.1. Bỏ forced reflow ở nút về đầu trang** (`resources/js/page-controls.js`)
- Callback `pageshow` không đọc `window.scrollY` đồng bộ nữa, mà kiểm tra sau khung hình kế tiếp bằng `requestAnimationFrame(() => setTimeout(...))`. Sự kiện `scroll` vẫn cập nhật nút như cũ.
- Kết quả: insight `forced-reflow-insight` của Lighthouse không còn mục nào. Lượt layout do font chuyển sang lượt Blink tự layout ở sự kiện load, nên tổng layout không giảm. Lợi ích là không còn layout bắt buộc trong callback.

**3.2. Gom lượt đọc trước lượt ghi ở hai rail sản phẩm** (`resources/js/home-offers.js`)
- Hai rail dùng chung một `ResizeObserver`.
- Mỗi lần cập nhật, đọc `scrollWidth`, `clientWidth`, `scrollLeft` của mọi rail trước, rồi mới ghi.
- Chỉ ghi `hidden` và `aria-disabled` khi giá trị thay đổi.
- Kết quả: layout bắt buộc trong callback giảm từ khoảng 5,9 ms xuống 2,4 ms, và chỉ còn một callback.

**3.3. Font italic riêng cho chữ in hoa** (`resources/css/fonts.css`, `resources/fonts/InterVariable-Italic-caps.woff2`)
- Tạo subset gồm khoảng trắng và A–Z từ `InterVariable-Italic-latin-vi.woff2` bằng HarfBuzz (`subset-font` cài tạm trong `%TEMP%`, không thêm vào dự án). File mới 13,3 KB thay cho 160,3 KB, giữ nguyên trục weight và đường nét glyph.
- Thêm `@font-face` cuối cùng với `unicode-range: U+0020, U+0041-005A`. Ký tự italic khác, nếu có, vẫn tải subset latin-vi như trước. Font gốc và các subset cũ không đổi.
- Kiểm tra: trang chủ chỉ tải `InterVariable-latin-vi` và `InterVariable-Italic-caps`. So ảnh chụp badge khi dùng subset mới và khi chặn subset mới (Chrome quay về subset latin-vi): ở 1440 px trùng từng byte, ở 412 px khác tối đa 1/255 trên 687/10.640 pixel, do làm mịn gradient.
- Kết quả: dung lượng tải giảm khoảng 147 KB.

**3.4. Nén HTML và JSON trên Apache** (`public/.htaccess`)
- Thêm `text/html` và `application/json` vào `AddOutputFilterByType DEFLATE`. HTML khoảng 77 KB giảm còn khoảng 12 KB. Lighthouse đã báo "No compression applied" cho document.
- HTML vẫn giữ `Cache-Control: no-cache, private`.
- `artisan serve` không đọc `.htaccess`, nên thay đổi này chỉ có tác dụng trên Apache.
- Lưu ý: trên HTTPS, nén HTML chứa token và dữ liệu do người dùng nhập cần cân nhắc rủi ro kiểu BREACH. Khi cần, có thể bỏ `text/html` khỏi dòng này.

**3.5. Bỏ truy vấn danh mục lặp** (`app/Providers/AppServiceProvider.php`)
- Header và footer cùng nhận `navigationCategories` từ một lần truy vấn mỗi request, lưu trong `request()->attributes`. Trước đó footer tự truy vấn lại vì composer chỉ gắn cho header.
- Kết quả: số truy vấn trang chủ giảm từ 9 xuống 8, nhanh hơn khoảng 0,6 ms. Thứ tự, số lượng và dữ liệu không đổi.

### 4. A/B từng thay đổi

| Bước | Cấu hình | Performance (3 lượt) | Trung vị | Bằng chứng trong trace |
| --- | --- | --- | ---: | --- |
| Đo đối chứng | A, artisan | 42 / 40 / 41 | 41 | Forced layout 301 ms trong `pageshow` |
| 3.1 `pageshow` | A, artisan | 42 / 41 / 46 | 42 | Không còn forced reflow từ JS |
| 3.2 rail | A, artisan | 43 / 44 / 41 | 43 | Layout trong callback 2,4 ms |
| Preload Inter thường (đã gỡ) | A, artisan | 40 / 40 / 40 | 40 | Vẫn layout lại toàn trang sau khi font tải xong |
| 3.3 + 3.4 font italic và gzip HTML | B, Apache | 87 / 96 / 74 | 87 | 525 KB, LCP 1,75 s |
| 3.3 + 3.4 font italic và gzip HTML | B, artisan | 77 / 68 / 72 | 72 | 712 KB, LCP 3,39 s |
| `php -S` + OPcache, không gzip | B | 73 / 60 / 72 | 72 | TTFB 144 ms, LCP 4,61 s |

Ở cấu hình A, bản cuối đạt trung vị 45 trên artisan và 55 trên Apache. FCP trên Apache là 0,66 s. TBT vẫn khoảng 11 s do mục 2.1.

### 5. Giả thuyết đã thử và loại bỏ

- **Preload `InterVariable-latin-vi.woff2`:** font tải và giải mã xong trước lượt layout đầu, nhưng `RemoteFontLoaded` chỉ được xử lý sau lượt layout đó. Trang vẫn layout ba lượt và điểm không tăng, nên đã gỡ.
- **Preload kèm `document.fonts...load()` sau stylesheet:** chỉ 1 trong 3 lượt dùng được Inter ngay ở lượt layout đầu. Kết quả phụ thuộc thời điểm, không ổn định nên không dùng.
- **`content-visibility: auto` cho các khối dưới màn hình đầu:** layout giảm khoảng 30%, nhưng chiều cao trang đổi từ 6.921 px xuống 5.466 px và có thêm một lượt layout muộn. Không dùng.
- **Bỏ `text-wrap: pretty/balance`, bỏ `text-rendering: optimizeLegibility`:** không có khác biệt đo được.
- **Đổi lịch callback theme-color:** chỉ tốn 3–14 ms tính lại style và không làm layout. Giữ nguyên để đúng màu thanh trình duyệt và không sao chép token màu.
- **Ảnh bị gắn LayoutImageUnsized** (ảnh sản phẩm Flash Sale, Bán chạy, ảnh bìa bài viết): khung đã giữ chỗ bằng `aspect-ratio` 1/1, 16/9 hoặc 2/1, CLS bằng 0. Không thêm kích thước.
- **Tách CSS:** coverage của `homepage-*.css` (154 KB) ở mobile là 44,6%, desktop 41,4%, gần như không đổi sau khi tương tác. `catalog.css` (2/164 selector khớp), `sale.css` (0/20) và `transactions.css` (10/386) gần như không dùng trên trang chủ. Các selector còn dùng gồm `.home-section`, `.product-image-fallback`, `.ajax-feedback*`, `.text-action`, `.search-submit`. Chưa tách vì phải chuyển các quy tắc này mà vẫn giữ cascade, và chưa kiểm hết các trạng thái giỏ hàng Ajax. Đây là bước tiếp theo nếu cần thêm điểm trên `artisan serve`.

### 5b. Ảnh LCP và slide

- Ảnh LCP vẫn là `img.home-hero-background` (`first.webp`, 5,2 KB), có sẵn trong HTML ban đầu với preload và `fetchpriority="high"`.
- Lighthouse xác nhận: ảnh tìm thấy được trong HTML, có ưu tiên cao, không lazy.
- Chrome chỉ tải một ứng viên srcset: `first-622.webp` ở mobile DPR 1,75, `first-933.webp` ở desktop.
- Slide thứ hai của carousel phụ tải khoảng 5,4 s sau khi vào trang, đúng lịch nạp trước 1 s rồi tự chuyển sau 5 s.

### 6. Cách chạy để đạt ≥ 80

1. Bật OPcache trong `C:\xampp\php\php.ini` (sao lưu file trước):
   ```ini
   zend_extension=opcache
   opcache.enable=1
   opcache.enable_cli=1
   opcache.memory_consumption=128
   opcache.max_accelerated_files=20000
   ```
2. Chạy trang qua Apache của XAMPP:
   - Đặt `DocumentRoot` và `<Directory>` về `D:/lập trình web/project/Group10/public`, với `AllowOverride All`.
   - Bật `mod_rewrite`, `mod_headers`, `mod_filter`, `mod_deflate` (mặc định XAMPP đã bật).
   - Cấu hình đã dùng khi đo nằm ở `%TEMP%\g10perf\apache\httpd.conf`, cổng 8081, dùng `php.ini` riêng ở `%TEMP%\g10perf\apache\php\`. File `php.ini` của XAMPP không bị sửa.
3. Chạy `npm.cmd run build` và dừng Vite dev nếu đang chạy.
4. Kiểm tra bằng `curl.exe -I -H "Accept-Encoding: gzip" http://localhost:8081/build/assets/<homepage>.css`. Phải thấy `Content-Encoding: gzip` và `Cache-Control: public, max-age=86400`.
5. Đo bằng DevTools → Lighthouse → Mobile → Navigation trên Chrome thường. Ở Chrome thường, GPU đã khởi động sẵn nên kết quả gần với cấu hình B.

Trên máy thật, nên đặt thêm `APP_ENV=production`, `APP_DEBUG=false` và chạy `php artisan optimize`.

### 7. Kiểm tra chức năng

- `npm.cmd run build` thành công.
- `php artisan test`: **126/126 đạt** (1.834 xác nhận).
- Kiểm tra tự động bằng Chrome ở 390 px, 412 px và 1440 px, chạy trên cả Apache và artisan: **63/63 đạt** ở mỗi máy chủ.
  - Nút về đầu trang: ẩn ở đầu trang; hiện khi cuộn; đúng khi mở URL có `#goc-suc-khoe`, reload giữa trang, quay lại bằng lịch sử và BFCache (`persisted = true`); Enter đưa về đầu trang và focus `#main-content`; reduced motion cuộn tức thì.
  - Carousel: duyệt hết 2 slide chính và 3 slide phụ bằng nút; tự chuyển 5 s; tắt tự chuyển khi bật reduced motion; mọi ảnh slide giải mã được.
  - Flash Sale và Bán chạy: mũi tên đúng ban đầu, khi bấm, ở cuối dải, khi dùng ArrowRight, và khi đổi kích thước từ 1440 sang 390 px. Ở 1440 px, Flash Sale không tràn nên mũi tên ẩn.
  - Khác: 18 ảnh lazy tải khi cuộn; menu mobile mở; chat mở.
  - Theme-color trang chủ là `#f5f3ee`. Các route `/san-pham`, `/danh-muc/3`, `/sale`, `/bai-viet`, `/dang-nhap`, `/gio-hang`, `/gioi-thieu` trả 200 với `#edf0f3`.
  - Console không có lỗi hoặc cảnh báo.
- Accessibility, Best Practices và SEO đạt 100 ở mọi lượt Lighthouse của bản cuối. CLS bằng 0.

### 8. Giới hạn còn lại

- Ở cấu hình A, TBT khoảng 10–11 s do GPU của Chrome headless (mục 2.1), không phải do trang.
- Trên `artisan serve`, Performance dừng ở khoảng 72. Lý do: CSS 154 KB và HTML 77 KB không nén, TTFB 550–630 ms, tệp tĩnh phải xếp hàng sau PHP.
- Font Inter thường vẫn làm trang layout lại một lần sau khi tải xong (khoảng 120–220 ms trên máy này). Muốn bỏ lượt này cần đổi `font-display` hoặc font dự phòng, tức là đổi typography trong lúc tải, nên chưa làm.
- Kết quả dao động giữa các lượt, ví dụ Apache cho 74 đến 96. Máy đo có ứng dụng khác chạy nền.
- Trong lúc làm, trình soạn thảo đã tự format `resources/views/pages/home.blade.php` và `app/Providers/AppServiceProvider.php`. Cả hai đã được khôi phục: `home.blade.php` về đúng 10.087 byte ban đầu, `AppServiceProvider.php` chỉ còn thay đổi ở mục 3.5.

### 9. Hoàn tác

- 3.1 và 3.2: bản gốc của hai file JS lưu ở `%TEMP%\g10perf\restore\orig-page-controls.js.txt` và `orig-home-offers.js.txt`. Chép đè rồi chạy `npm.cmd run build`.
- 3.3: xóa khối `@font-face` cuối trong `resources/css/fonts.css` và file `resources/fonts/InterVariable-Italic-caps.woff2`, rồi build lại.
- 3.4: bỏ `text/html application/json` khỏi dòng `AddOutputFilterByType` trong `public/.htaccess`.
- 3.5: chuyển lại `$view->with('navigationCategories', Category::orderBy('id')->get());` vào composer `partials.header` và xóa composer chung.
- Máy chủ tạm và bản sao 2bf60ad nằm trong `%TEMP%\g10perf\`, có thể xóa cả thư mục. Không có migration hay thay đổi dữ liệu.

---

## Đợt 1


### 1. Công nghệ và cách đo

Dự án dùng Laravel 12, PHP 8.2, Blade, MySQL/MariaDB, Tailwind CSS 4 và Vite. Route `/` đi qua `HomeController`, render `resources/views/pages/home.blade.php` trong `resources/views/layouts/app.blade.php`. Các khối trang chủ nằm trong `resources/views/partials/home/`.

Từ thư mục dự án, build tệp production và dùng máy chủ ở cổng 8000. Nếu cổng đang chạy đúng dự án, giữ tiến trình đó và bỏ qua lệnh `serve`. Dừng Vite dev nếu đang chạy để Laravel dùng manifest của bản build.

```powershell
npm.cmd run build
php artisan serve --host=127.0.0.1 --port=8000
```

Lệnh đo Mobile Navigation cho Windows. Đo tuần tự, dùng cùng phiên bản Lighthouse và thiết lập trình duyệt cho cả ba lượt.

```powershell
foreach ($run in 1..3) {
    npx.cmd --yes lighthouse@13.6.0 http://127.0.0.1:8000 --form-factor=mobile --only-categories=performance,accessibility,best-practices,seo --output=json --output=html --output-path="./lighthouse-after-$run"
}
```

### 2. Khảo sát trước khi sửa

1. **LCP là nền slide chính đầu tiên.** Lighthouse Mobile 13.6 chọn `img.home-hero-background` dùng `background1.png`. Ảnh đã có mặt trong HTML, tải ngay với ưu tiên cao. Nền và banner đầu cộng khoảng 1.235 KB. Các ảnh nền và banner của slide chính thứ hai cùng hai slide phụ ẩn cộng thêm khoảng 6.618 KB và cũng được yêu cầu ngay. Carousel còn đợi giải mã toàn bộ slide trước khi bắt đầu bộ đếm.
2. **Ảnh sản phẩm chiếm phần lớn dung lượng.** Flash Sale và Bán chạy dùng ảnh gốc đến 2.560 × 2.560 px, có ảnh trên 4 MB. Flash Sale đủ gần màn hình đầu để Chrome nạp trước dù đã có `loading="lazy"`. Hai banner bên phải và slide phụ đầu đều nằm trong viewport Mobile của Lighthouse.
3. **CSS chặn render và font nặng.** Bản Vite đã minify CSS chung khoảng 180 KB và JavaScript khoảng 44 KB. Trang chủ còn chờ tệp Motion CSS khoảng 26 KB. Hai font Inter Variable tự host chiếm khoảng 740 KB. JavaScript Vite và hai script chuyển động đã dùng `type="module"`, nên trình duyệt thực thi sau khi phân tích HTML.
4. **Header máy chủ cục bộ.** HTML ban đầu tải ảnh, font, CSS và JS cục bộ. Bộ dữ liệu đang chạy dùng ảnh cùng miền trên trang chủ. Máy chủ PHP tại cổng 8000 trả HTML `Cache-Control: no-cache, private`. Ảnh kiểm tra thiếu `Cache-Control` và phản hồi mẫu thiếu gzip hoặc Brotli.

### 3. Thay đổi

| Nhóm | File hoặc thư mục | Vấn đề gốc | Cách sửa | Chỉ số dự kiến |
| --- | --- | --- | --- | --- |
| Nền và banner chính | `resources/views/pages/home.blade.php`, `resources/views/layouts/app.blade.php`, `public/images/optimized/home/{background,banner}/` | PNG nặng và hai slide cùng bắt đầu tải | Preload đúng ảnh nền LCP trong head, giữ ưu tiên cao cho nền và banner đầu. Ba cỡ WebP cho mỗi banner chính, giữ tỷ lệ và kích thước vùng hiển thị | LCP, Speed Index, CLS |
| Slide và banner phụ | `resources/views/pages/home.blade.php`, `resources/js/home-hero.js`, `public/images/optimized/home/promotions/` | Slide ẩn tải cùng đợt với slide đầu | Đưa slide chưa hoạt động vào `template`. Nạp trước khoảng 1 giây khi sắp tự chuyển, hoặc khi bấm mũi tên. Chờ giải mã trước khi đổi và giữ thao tác bàn phím, reduced motion, khoảng tự chuyển 5/10 giây | LCP, Speed Index |
| Sản phẩm | `app/Models/Product.php`, `resources/views/components/product-image.blade.php`, `resources/views/partials/home/{flash-sale,best-sellers}.blade.php`, `public/images/optimized/home/products/` | Thẻ nhỏ dùng PNG gốc | Chỉ hai rail trang chủ bật thumbnail WebP và `decoding="async"`. Ảnh tải lên, URL bên ngoài và SKU chưa có thumbnail đi qua logic nguồn hiện tại. Các ô ảnh dùng tỷ lệ CSS 1∶1 và `object-fit: contain` | Speed Index, LCP, CLS |
| Logo | `resources/views/partials/{header,footer}.blade.php`, `public/images/optimized/home/logo-*.webp` | Hai vị trí dùng cùng PNG 426 px | WebP lossless với hai cỡ, tải lười logo footer ở trang chủ. Metadata chia sẻ vẫn trỏ PNG | Speed Index, LCP |
| Nội dung dưới màn hình đầu | `resources/views/pages/home.blade.php`, `resources/views/partials/home/order-steps.blade.php`, `resources/css/home-redesign.css`, thư mục ảnh `health/` và `order/` tối ưu, `resources/images/home/categories-background.webp` | Ảnh bìa và nền danh mục lớn, minh họa hướng dẫn dùng PNG | WebP cho ảnh bìa và nền, WebP lossless cho minh họa. Duy trì lazy, async và khung ảnh CSS/HTML. Bài viết dùng đường dẫn bên ngoài bảng ảnh vẫn dùng URL đã lưu | Speed Index, CLS |
| Font | `resources/css/fonts.css`, `resources/fonts/InterVariable*-latin-vi.woff2` | Tải hai font Inter với toàn bộ bảng ký tự | Tạo hai subset WOFF2 từ chính font nguồn, giữ trục weight, kiểu và `font-display: swap`. Qua `unicode-range` để tải bản đầy đủ khi cần ký tự khác | Speed Index, FCP |
| CSS production | `vite.config.js`, `resources/css/{app,homepage,theme}.css`, `resources/views/layouts/app.blade.php` | Trang chủ tải thêm CSS quản trị, giỏ hàng, Giới thiệu, tin tức và một request Motion CSS riêng | Chọn entry CSS dành cho trang chủ, gộp Motion CSS vào entry này và giữ thứ tự cascade. Tệp CSS chặn render của trang chủ giảm từ khoảng 206 KB xuống 154 KB | FCP, LCP, Speed Index |
| JavaScript production | `vite.config.js`, `resources/js/{app,homepage,page-controls}.js`, `resources/views/layouts/app.blade.php` | Trang chủ tải bundle của nhiều chức năng ở route khác và hai module Motion/Moments không có phần tử để khởi tạo | Tách entry trang chủ, dùng chung điều hướng, giỏ hàng Ajax, chat và nút chung. Trang chủ tải khoảng 11 KB JavaScript Vite sau minify. Motion/Moments vẫn chạy trên các route khác | TBT, Speed Index |
| Khởi tạo layout | `resources/js/{home-offers,page-controls}.js`, `resources/views/layouts/app.blade.php` | Đọc kích thước rail, vị trí cuộn và màu thanh trình duyệt trong đợt render đầu | Dùng lượt thông báo đầu của `ResizeObserver` cho mũi tên rail, `pageshow` cho nút về đầu trang và `load` cho theme-color trang chủ | TBT, FCP |
| Máy chủ triển khai | `public/.htaccess` | Máy chủ hiện tại phục vụ tệp tĩnh thiếu cache và nén | Apache nén CSS, JS, SVG bằng gzip khi mô-đun có sẵn. Tệp tĩnh phù hợp nhận `Cache-Control: public, max-age=86400` | FCP, Speed Index, điều hướng lặp lại |

### 4. Kiểm kê và dung lượng ảnh

Bảng gồm 24 ảnh raster riêng biệt được tham chiếu ở trang chủ với dữ liệu lúc khảo sát. KB tính theo 1.000 byte. Mỗi biến thể được so với tệp gốc của ảnh đó. Cột cuối đều là WebP. Một số ảnh sản phẩm xuất hiện ở cả hai rail. Các mục danh mục và biểu tượng cam kết dùng văn bản, CSS hoặc SVG nội tuyến. Favicon `public/favicon.ico` giữ 8,98 KB, chứa cỡ 16, 32, 48 và 64 px.

| Vị trí | Tệp gốc | Định dạng, px và KB trước | Tệp mới cùng px, KB và mức giảm |
| --- | --- | --- | --- |
| Nền hero 1 (LCP) | `public/images/background/background1.png` | PNG, 1452×720, 782.66 KB | `public/images/optimized/home/background/first.webp` (1452×720, 5.23 KB, −99.3%) |
| Nền hero 2 | `public/images/background/background2.png` | PNG, 1468×844, 1715.38 KB | `public/images/optimized/home/background/second.webp` (1468×844, 28.11 KB, −98.4%) |
| Banner chính 1 | `public/images/banner/banner1.png` | PNG, 933×252, 452.54 KB | `public/images/optimized/home/banner/first-311.webp` (311×84, 8.29 KB, −98.2%)<br>`public/images/optimized/home/banner/first-622.webp` (622×168, 21.27 KB, −95.3%)<br>`public/images/optimized/home/banner/first-933.webp` (933×252, 36.32 KB, −92.0%) |
| Banner chính 2 | `public/images/banner/banner2.png` | PNG, 1855×569, 2215.63 KB | `public/images/optimized/home/banner/second-560.webp` (560×172, 21.27 KB, −99.0%)<br>`public/images/optimized/home/banner/second-1000.webp` (1000×307, 45.95 KB, −97.9%)<br>`public/images/optimized/home/banner/second-1484.webp` (1484×455, 74.96 KB, −96.6%) |
| Carousel phụ 1 | `public/images/banner-nho/1.png` | PNG, 1920×587, 1174.57 KB | `public/images/optimized/home/promotions/first-480.webp` (480×147, 14.03 KB, −98.8%)<br>`public/images/optimized/home/promotions/first-800.webp` (800×245, 28.58 KB, −97.6%)<br>`public/images/optimized/home/promotions/first-1200.webp` (1200×367, 47.74 KB, −95.9%) |
| Carousel phụ 2 | `public/images/banner-nho/2.png` | PNG, 1920×587, 1659.87 KB | `public/images/optimized/home/promotions/second-480.webp` (480×147, 17.30 KB, −99.0%)<br>`public/images/optimized/home/promotions/second-800.webp` (800×245, 38.38 KB, −97.7%)<br>`public/images/optimized/home/promotions/second-1200.webp` (1200×367, 67.45 KB, −95.9%) |
| Carousel phụ 3 | `public/images/banner-nho/3.png` | PNG, 1920×587, 1027.66 KB | `public/images/optimized/home/promotions/third-480.webp` (480×147, 14.12 KB, −98.6%)<br>`public/images/optimized/home/promotions/third-800.webp` (800×245, 29.80 KB, −97.1%)<br>`public/images/optimized/home/promotions/third-1200.webp` (1200×367, 50.30 KB, −95.1%) |
| Banner phụ bên phải 1 | `public/images/banner-nho/right/1.png` | PNG, 811×231, 170.03 KB | `public/images/optimized/home/promotions/cancer-guide.webp` (811×231, 17.63 KB, −89.6%) |
| Banner phụ bên phải 2 | `public/images/banner-nho/right/2.png` | PNG, 1215×348, 212.79 KB | `public/images/optimized/home/promotions/address.webp` (810×232, 17.50 KB, −91.8%) |
| Logo đầu và cuối trang | `public/images/logo2.png` | PNG, 426×170, 74.28 KB | `public/images/optimized/home/logo-213.webp` (213×85, 15.75 KB, −78.8%)<br>`public/images/optimized/home/logo-426.webp` (426×170, 44.22 KB, −40.5%) |
| Ảnh bìa bài ung thư | `public/images/health/cancer-guide.jpg` | JPEG, 1440×810, 200.28 KB | `public/images/optimized/home/health/cancer-guide.webp` (960×540, 43.06 KB, −78.5%) |
| Ảnh bìa bài huyết áp | `public/images/health/blood-pressure.jpg` | JPEG, 1280×1146, 158.06 KB | `public/images/optimized/home/health/blood-pressure.webp` (640×573, 21.07 KB, −86.7%) |
| Ảnh bìa bài rửa tay | `public/images/health/handwashing.jpg` | JPEG, 1280×957, 273.90 KB | `public/images/optimized/home/health/handwashing.webp` (640×478, 33.92 KB, −87.6%) |
| Bước đăng nhập | `public/images/home/order-step-account.png` | PNG, 457×340, 14.72 KB | `public/images/optimized/home/order/account.webp` (457×340, 7.76 KB, −47.3%) |
| Bước đặt hàng | `public/images/home/order-step-products.png` | PNG, 670×400, 43.37 KB | `public/images/optimized/home/order/products.webp` (670×400, 12.13 KB, −72.0%) |
| Bước giao hàng | `public/images/home/order-step-delivery.png` | PNG, 670×401, 43.49 KB | `public/images/optimized/home/order/delivery.webp` (670×401, 11.92 KB, −72.6%) |
| Flash Sale và Bán chạy | `public/images/Augmentin 625mg GSK - Hộp 14 viên.png` | PNG, 1470×1410, 857.73 KB | `public/images/optimized/home/products/Augmentin 625mg GSK - Hộp 14 viên.webp` (480×460, 12.74 KB, −98.5%) |
| Flash Sale và Bán chạy | `public/images/Bioderma Sensibio H2O - Chai 500ml.png` | PNG, 2560×2560, 1881.41 KB | `public/images/optimized/home/products/Bioderma Sensibio H2O - Chai 500ml.webp` (480×480, 11.92 KB, −99.4%) |
| Bán chạy | `public/images/Blackmores Bio C 1000mg - Hộp 31 viên.png` | PNG, 2560×2560, 2961.54 KB | `public/images/optimized/home/products/Blackmores Bio C 1000mg - Hộp 31 viên.webp` (480×480, 17.85 KB, −99.4%) |
| Flash Sale và Bán chạy | `public/images/Băng cuộn Bảo Thạch 0,1x2m - Gói 5 cuộn.png` | PNG, 960×960, 1121.99 KB | `public/images/optimized/home/products/Băng cuộn Bảo Thạch 0,1x2m - Gói 5 cuộn.webp` (480×480, 22.27 KB, −98.0%) |
| Flash Sale | `public/images/Băng cá nhân Urgo Waterproof 2x7,2cm - Hộp 50 miếng.png` | PNG, 447×447, 235.65 KB | `public/images/optimized/home/products/Băng cá nhân Urgo Waterproof 2x7,2cm - Hộp 50 miếng.webp` (447×447, 26.19 KB, −88.9%) |
| Bán chạy | `public/images/DHC Vitamin C Hard Capsule - Gói 60 viên.png` | PNG, 2560×2560, 4201.55 KB | `public/images/optimized/home/products/DHC Vitamin C Hard Capsule - Gói 60 viên.webp` (480×480, 30.61 KB, −99.3%) |
| Flash Sale và Bán chạy | `public/images/Sensodyne Repair And Protect Deep Repair Whitening - Tuýp 100g.png` | PNG, 700×700, 205.60 KB | `public/images/optimized/home/products/Sensodyne Repair And Protect Deep Repair Whitening - Tuýp 100g.webp` (480×480, 12.47 KB, −93.9%) |
| Nền mục danh mục (CSS) | `resources/images/home/categories-background.jpg` | JPEG, 3000×686, 124.39 KB | `resources/images/home/categories-background.webp` (2400×549, 32.39 KB, −74.0%) |

### 5. Kết quả Lighthouse Mobile

Điểm trước là số người dùng ghi nhận trong Chrome DevTools. Ba lượt sau chạy Lighthouse CLI 13.6.0, Chrome Headless, Mobile Navigation với mô phỏng throttling và tải mới ở `http://127.0.0.1:8000/`. Cột cuối lấy trung bình số học của ba lượt.

| Chỉ số | Trước | Lượt 1 | Lượt 2 | Lượt 3 | Trung bình sau |
| --- | ---: | ---: | ---: | ---: | ---: |
| Performance | 64 | 39 | 40 | 37 | **38,7** |
| Accessibility | 100 | 100 | 100 | 100 | **100** |
| Best Practices | 100 | 100 | 100 | 100 | **100** |
| SEO | 100 | 100 | 100 | 100 | **100** |
| FCP | 4,50 s | 1,77 s | 1,12 s | 2,07 s | **1,65 s** |
| LCP | 30,90 s | 5,51 s | 5,46 s | 5,82 s | **5,60 s** |
| TBT | 0 ms | 11.332 ms | 12.630 ms | 4.852 ms | **9.605 ms** |
| CLS | 0 | 0 | 0 | 0 | **0** |
| Speed Index | 4,50 s | 13,28 s | 10,79 s | 18,51 s | **14,19 s** |

Để kiểm tra khác biệt giữa môi trường đo, đã chạy thêm một lượt CLI trên mã gốc trước khi sửa. Lượt đó cho Performance 36, LCP 57,94 s, TBT 10.429 ms và dung lượng tải khoảng 22,39 MB. Sau tối ưu, trung bình ba lượt CLI giảm còn **0,94 MB**, khoảng **96%**. Các báo cáo HTML/JSON của ba lượt nằm ở `%TEMP%\group10-lighthouse-final\`.

**Mục tiêu Performance ≥ 90 chưa đạt.** FCP trung bình dưới 1,8 s và CLS giữ 0. Ba điểm Accessibility, Best Practices, SEO giữ 100 ở cả ba lượt. LCP còn trên 4 s, TBT trên 0 ms và Speed Index trên 3,4 s. Các số CLI cần đọc trong bối cảnh lượt chạy mã gốc đo tại cùng máy đã khác số DevTools ban đầu.

Ở lượt cuối thứ nhất, ảnh LCP được yêu cầu khoảng 66 ms sau byte đầu tiên và tải trong 39 ms theo trace, còn thời gian chờ vẽ khoảng 6,16 s. TTFB ba lượt dao động 1,24–4,86 s. Chẩn đoán ghi nhận phần lớn thời gian main thread ở nhóm *Other*, gồm tác vụ dài không quy được về một URL. CSS trang chủ vẫn là một tài nguyên chặn render. Tách CSS/JavaScript và giảm ảnh/font đã giảm chi phí tải, nhưng chưa đủ để đạt các ngưỡng đo còn lại trên máy chủ đang chạy.

### 6. Kiểm tra và triển khai

- `npm.cmd run build` thành công. Kiểm tra cú pháp PHP và JavaScript cùng `git diff --check` đạt.
- Bộ kiểm thử Laravel trên SQLite trong bộ nhớ đạt **126/126**, với 1.834 xác nhận.
- Chrome ở 390 px và 1440 px tải và giải mã các ảnh. Đã thử toàn bộ slide, tự chuyển, menu mobile, rail Flash Sale, nút về đầu trang và mở/đóng chat. Console sạch. Các route `/san-pham`, `/danh-muc/3`, `/sale`, `/bai-viet`, `/dang-nhap` và `/gio-hang` trả 200 và tải entry dùng chung.
- Ảnh chụp đối chiếu ở hai viewport cho thấy bố cục màn hình đầu khớp. Sai khác nhỏ ở chi tiết ảnh phù hợp với WebP và resize. Bản đối chiếu ở `%TEMP%\group10-compare-390.png` và `%TEMP%\group10-compare-1440.png`.

Đã kiểm tra cấu hình bằng Apache/XAMPP tạm trên loopback. Trang chủ và danh sách sản phẩm trả 200. Tệp CSS trang chủ trả `Content-Encoding: gzip`, `Vary: Accept-Encoding` và khoảng 30,8 KB khi nén. CSS và ảnh WebP đều trả `Cache-Control: public, max-age=86400`.

Một lượt đối chứng Lighthouse Mobile trên Apache tạm với gzip và OPcache cho Performance **45**, FCP **1,11 s**, LCP **4,62 s**, TTFB **0,47 s**, TBT **11.973 ms**, Speed Index **8,77 s** và CLS **0**. Accessibility, Best Practices và SEO đều 100. Tải trang khoảng **0,79 MB**. Báo cáo ở `%TEMP%\group10-apache-validation\lighthouse-apache.json`. Máy chủ đối chứng đã dừng sau khi đo.

Máy chủ `php artisan serve` không đọc `.htaccess`. Với Apache/XAMPP, đặt DocumentRoot tại thư mục `public/`, cho phép thực thi `.htaccess` trong thư mục đó và bật `mod_rewrite`, `mod_headers`, `mod_filter`, `mod_deflate`. Sau khi bổ sung các mô-đun, kiểm tra CSS/JS bằng `curl.exe -I -H "Accept-Encoding: gzip" <URL-CSS>` và kiểm tra cache với một URL WebP. Trên môi trường triển khai thật, dùng `APP_ENV=production`, `APP_DEBUG=false` và có thể chạy `php artisan optimize` sau khi cấu hình xong. Giữ cache công khai cho tài nguyên tĩnh, với CSS/JS Vite có hash có thể tăng TTL sau khi triển khai.

Khi đối chiếu bằng mắt, kiểm tra độ rõ của chữ trên banner ở mobile, nền ở cả hai slide chính, các điểm cắt ảnh và mũi tên Flash Sale. Đo lại bằng cùng hồ sơ Chrome DevTools đã cho điểm 64 để có phép so sánh trực tiếp.

### 7. Hoàn tác

- Nếu thay đổi đã được commit, dùng `git revert <commit-tối-ưu>` rồi chạy `npm.cmd run build`.
- Nếu đang ở working tree, xem `git diff` và hoàn tác các phần ở bảng thay đổi. Xóa riêng các tệp mới thuộc `public/images/optimized/home/`, hai font `*-latin-vi.woff2`, `resources/images/home/categories-background.webp`, hai tệp CSS `homepage.css` và `theme.css`, hai tệp JS `homepage.js` và `page-controls.js`. Chạy lại `npm.cmd run build` để tạo manifest khớp với Blade.
- Ảnh gốc và font gốc vẫn nằm ở đường dẫn ban đầu. Không cần phục hồi dữ liệu hoặc chạy migration.

