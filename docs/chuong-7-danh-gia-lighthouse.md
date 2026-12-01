# CHƯƠNG 7. ĐÁNH GIÁ WEBSITE BẰNG LIGHTHOUSE

Một website bán thuốc trực tuyến cần đúng chức năng, nhưng cũng cần tải nhanh trên điện thoại, dễ dùng với mọi người, an toàn và dễ được công cụ tìm kiếm thu thập. Chương này dùng Google Lighthouse để đánh giá trang chủ của An Tâm Pharmacy theo bốn tiêu chí: Performance, Accessibility, Best Practices và SEO. Trên cơ sở đó, chương phân tích các vấn đề Lighthouse phát hiện, trình bày giải pháp đã áp dụng và so sánh kết quả trước và sau tối ưu.

Mọi số liệu trong chương lấy từ ba nguồn, và mỗi số đều ghi rõ nguồn:

- **(DT)**: kết quả Lighthouse trong Chrome DevTools do thành viên nhóm tự đo và cung cấp;
- **(CLI)**: kết quả Lighthouse dòng lệnh do nhóm chạy lại, lưu dưới dạng báo cáo JSON;
- **(Trace)**: thời gian quan sát trực tiếp trong tệp trace hiệu năng của Chrome.

## 7.1. Môi trường và phương pháp đánh giá

### 7.1.1. Đối tượng đánh giá

Đối tượng đánh giá là trang chủ (`/`) của An Tâm Pharmacy. Website xây dựng bằng Laravel 12 trên PHP 8.2.12 của XAMPP, giao diện viết bằng Blade, định dạng bằng Tailwind CSS 4 và đóng gói bằng Vite 7.3.8. Dữ liệu lưu trong MySQL/MariaDB của XAMPP. Trang chủ chọn để đánh giá vì đây là trang người dùng mở đầu tiên và có nhiều thành phần nhất: thanh đầu trang, băng chuyền ảnh lớn, banner phụ, danh mục nhanh, Flash Sale, sản phẩm bán chạy, bài viết sức khỏe, hướng dẫn đặt hàng, chân trang và hộp chat tư vấn. Mọi phép đo đều chạy trên bản build production của Vite, không dùng Vite dev.

### 7.1.2. Công cụ và cấu hình đo

Lighthouse là công cụ mã nguồn mở của Google. Công cụ tải trang trong một trình duyệt có kiểm soát, ghi lại hoạt động mạng và luồng chính, rồi chấm điểm từ 0 đến 100 cho từng nhóm tiêu chí. Nhóm dùng Lighthouse ở hai dạng:

1. **Chrome DevTools (DT).** Thành viên nhóm chạy trực tiếp trên trình duyệt Chrome cá nhân với chế độ Mobile. Ở lượt đo gần nhất, Lighthouse cảnh báo rằng tiện ích Chrome và dữ liệu IndexedDB đã ảnh hưởng tới kết quả.
2. **Lighthouse CLI 13.6.0 (CLI).** Nhóm chạy với Chrome 158.0.8127.38 ở chế độ headless. Mỗi lượt đo là một lần tải mới, đã xóa cache và dữ liệu lưu trữ. Cấu hình cụ thể đọc từ trường `configSettings` của báo cáo JSON:

| Thông số             | Giá trị                                            |
| -------------------- | -------------------------------------------------- |
| Thiết bị giả lập     | Mobile, màn hình 412 × 823 px, tỉ lệ điểm ảnh 1,75 |
| Phương pháp giới hạn | `simulate` (mô phỏng)                              |
| Mạng mô phỏng        | RTT 150 ms, băng thông 1.638,4 Kbps                |
| CPU mô phỏng         | Chậm hơn máy đo 4 lần                              |
| Nhóm tiêu chí        | Performance, Accessibility, Best Practices, SEO    |

Với cấu hình mặc định (gọi là **cấu hình A**), trace có lấy mẫu CPU cho thấy một tác vụ dài 1,3–2,8 s trên luồng chính, trong đó khoảng 73% số mẫu ở trạng thái rỗi (1.428/1.950 mẫu) (Trace). Tác vụ này là bước đóng trang trống trước khi điều hướng: nó phải chờ luồng `VizCompositorThread` của tiến trình GPU, vốn bận khoảng 1,8 s. Đây là lỗi của môi trường đo headless trên máy này, không phải của mã nguồn website. Riêng tác vụ này đã làm Total Blocking Time (TBT) tăng thêm khoảng 10 s. Để so sánh các bản mã nguồn một cách công bằng, nhóm dùng thêm **cấu hình B**: giữ nguyên mọi thông số của cấu hình A và chỉ thêm cờ `--disable-gpu` cho Chrome. Ở cấu hình B, nhóm "Other" của luồng chính giảm từ khoảng 10.000 ms xuống dưới 1.000 ms. Trace DevTools của thành viên nhóm không có tác vụ treo kiểu này. Trừ khi ghi rõ, các bảng so sánh trong chương dùng cấu hình B.

### 7.1.3. Môi trường máy chủ

Nhóm đo trên ba máy chủ cục bộ, tất cả dùng cùng một cơ sở dữ liệu:

| Máy chủ                                           | Cổng | Đặc điểm                                                                                      |
| ------------------------------------------------- | ---- | --------------------------------------------------------------------------------------------- |
| `php artisan serve`                               | 8000 | Máy chủ dựng sẵn của PHP, xử lý từng request một, không nén tệp tĩnh                          |
| Apache 2.4.58 + mod_php + OPcache                 | 8081 | Cấu hình tạm để đối chứng. Đọc `public/.htaccess`, nén gzip, gắn `Cache-Control` cho tệp tĩnh |
| Bản sao commit `2bf60ad` trên `php artisan serve` | 8003 | Mã nguồn trước khi tối ưu, dùng làm mốc so sánh                                               |

### 7.1.4. Quy trình đánh giá

Mỗi phương án được đo ít nhất ba lượt liên tiếp. Chương báo cáo từng lượt, trung vị và có khi kèm trung bình. Nhóm dùng trung vị vì điểm Performance dao động đáng kể giữa các lượt: máy đo đồng thời chạy nhiều ứng dụng khác như trình duyệt, Discord và ChatGPT. Ngoài điểm Lighthouse, nhóm còn:

- đo thời gian phản hồi HTTP bằng script, mỗi phép đo 7 vòng;
- đo thời gian từng phần trong xử lý PHP;
- kiểm tra chức năng tự động ở các độ rộng 390, 412 và 1440 px;
- chạy bộ kiểm thử của Laravel.

Mỗi thay đổi được đo riêng (A/B) trước khi quyết định giữ hay gỡ.

## 7.2. Kết quả Performance

### 7.2.1. Cách Lighthouse tính điểm Performance

Theo trọng số ghi trong báo cáo JSON của Lighthouse 13.6.0, điểm Performance tổng hợp từ năm chỉ số:

| Chỉ số                         | Ý nghĩa                                               | Trọng số |
| ------------------------------ | ----------------------------------------------------- | -------: |
| First Contentful Paint (FCP)   | Thời điểm nội dung đầu tiên hiện ra                   |      10% |
| Largest Contentful Paint (LCP) | Thời điểm phần tử lớn nhất trong màn hình đầu được vẽ |      25% |
| Total Blocking Time (TBT)      | Tổng thời gian luồng chính bị chặn quá 50 ms          |      30% |
| Cumulative Layout Shift (CLS)  | Mức xê dịch bố cục                                    |      25% |
| Speed Index (SI)               | Tốc độ nội dung hiện đầy màn hình                     |      10% |

TBT và LCP cộng lại chiếm 55% điểm, nên hai chỉ số này quyết định phần lớn kết quả. Trên trang chủ, phần tử LCP ở mọi lượt đo là ảnh nền của slide đầu tiên (`img.home-hero-background`).

### 7.2.2. Kết quả ban đầu

**Bản gốc, trước mọi tối ưu (commit `2bf60ad`).** DevTools ghi Performance **64**, FCP **4,5 s**, LCP **30,9 s**, TBT **0 ms**, SI **4,5 s**, CLS **0** (DT). Nhóm đo lại bản này bằng CLI:

| Cấu hình            | Các lượt     | Trung vị |    FCP |     LCP |       TBT |      SI | Dung lượng tải |
| ------------------- | ------------ | -------: | -----: | ------: | --------: | ------: | -------------: |
| A (mặc định)        | 30 / 34 / 34 |       34 | 1,95 s | 31,01 s | 12.530 ms | 19,14 s |      12.519 KB |
| B (`--disable-gpu`) | 64 / 48 / 58 |       58 | 1,82 s | 28,67 s |    572 ms |  3,45 s |      12.519 KB |

Lượt đầu ở cấu hình B cho đúng **64**, trùng với điểm DevTools. Điều này cho thấy cấu hình B gần với điều kiện đo DevTools của nhóm. Ở cả hai cấu hình, LCP của bản gốc đều trên 28 s, và trang tải hơn 12,5 MB qua 29 request, trong đó có 19 ảnh.

**Sau đợt tối ưu thứ nhất** (chuyển ảnh sang WebP, tách CSS và JS riêng cho trang chủ, tạo font subset), DevTools ghi Performance **46**, FCP **3,9 s**, LCP **5,3 s**, TBT **1.190 ms**, SI **5,0 s**, CLS **0** (DT). LCP giảm mạnh nhưng TBT tăng từ 0 lên 1.190 ms, nên điểm thấp hơn bản gốc. Phần 7.6 phân tích nguyên nhân.

### 7.2.3. Kết quả sau tối ưu

Bảng 7.1 trình bày kết quả CLI theo cấu hình B. Ba dòng cuối là bản mã nguồn cuối cùng.

**Bảng 7.1. Kết quả Performance theo từng giai đoạn (CLI, cấu hình B)**

| Giai đoạn                                | Máy chủ                 | Các lượt               | Trung vị |    FCP |     LCP |      TBT |     SI | Dung lượng tải |
| ---------------------------------------- | ----------------------- | ---------------------- | -------: | -----: | ------: | -------: | -----: | -------------: |
| Bản gốc `2bf60ad`                        | artisan serve           | 64 / 48 / 58           |       58 | 1,82 s | 28,67 s |   572 ms | 3,45 s |      12.519 KB |
| Sau đợt 1 (kèm hai sửa JS nhỏ của đợt 2) | artisan serve           | 55 / 56 / 65           |       56 | 1,74 s |  5,21 s | 1.111 ms | 2,84 s |         856 KB |
| Sau đợt 2                                | artisan serve           | 77 / 68 / 72           |       72 | 2,03 s |  3,39 s |   584 ms | 2,70 s |         712 KB |
| Sau đợt 2b, lần đo 1                     | artisan serve + OPcache | 84 / 76 / 66           |       76 | 1,28 s |  3,92 s |   420 ms | 1,53 s |         648 KB |
| Sau đợt 2b, lần đo 2                     | artisan serve + OPcache | 73 / 65 / 65 / 71 / 64 |       65 | 0,98 s |  3,70 s |   958 ms | 2,07 s |         648 KB |
| Sau đợt 2                                | Apache + OPcache + gzip | 87 / 96 / 74           |   **87** | 1,19 s |  1,75 s |   221 ms | 1,47 s |         525 KB |

Hai lần đo sau đợt 2b chạy trên cùng mã nguồn, chỉ khác thời điểm. Gộp lại 8 lượt (84, 76, 66, 73, 65, 65, 71, 64), trung vị là **68,5** và trung bình là **70,5**. Kết quả này khớp với điểm **70** mà DevTools ghi khi đo trên `php artisan serve` (DT). Trên Apache, ba lượt có trung bình 85,7. CLS bằng 0 ở mọi lượt đo.

Ở cấu hình A, bản cuối cùng đạt trung vị 45 trên `artisan serve` và 55 trên Apache. Mức chênh so với cấu hình B gần như hoàn toàn do tác vụ chờ GPU đã nêu ở mục 7.1.2.

### 7.2.4. Nhận xét

Kết quả cho thấy điểm Performance phụ thuộc vào cả mã nguồn lẫn máy chủ. Cùng một bản mã nguồn, Apache có OPcache và gzip đạt trung vị 87, còn `php artisan serve` chỉ đạt 65–76. Với `artisan serve`, LCP còn khoảng 3,4–3,9 s và chưa đạt mức "tốt" (2,5 s) của Lighthouse. TBT còn dao động 264–1.292 ms giữa các lượt dù mã nguồn không đổi.

## 7.3. Kết quả Accessibility

Trang chủ đạt **100** điểm Accessibility ở mọi lượt đo, cả bản gốc lẫn bản sau tối ưu (CLI), và cả ở DevTools (DT). Trong 76 mục kiểm tra của nhóm này:

- 31 mục tự động đều đạt;
- 35 mục không áp dụng cho trang;
- 10 mục cần kiểm tra thủ công.

Các mục tự động đã đạt gồm:

- **Tên và nhãn:**
    - mọi ảnh có thuộc tính `alt` (`image-alt`);
    - mọi nút có tên (`button-name`);
    - mọi liên kết có tên (`link-name`);
    - mọi ô nhập có nhãn (`label`).
- **Ngôn ngữ và tiêu đề:** khai báo ngôn ngữ `lang="vi"` hợp lệ, có tiêu đề trang, thứ tự tiêu đề đúng (`heading-order`).
- **Độ tương phản và kích thước:** chữ đủ tương phản với nền (`color-contrast`), vùng chạm đủ lớn (`target-size`), thẻ viewport cho phép phóng to.
- **ARIA:** các thuộc tính và vai trò ARIA hợp lệ, có liên kết bỏ qua đến nội dung chính (`skip-link`), có một vùng `main`.

Mười mục thủ công liên quan đến bàn phím, focus và thứ tự đọc. Lighthouse không tự kiểm tra được các mục này nên nhóm kiểm tra bằng script tự động trên trình duyệt (xem mục 7.7.4):

- nút "Về đầu trang" dùng được bằng phím Enter và chuyển focus về `#main-content`;
- dải sản phẩm cập nhật đúng thuộc tính `aria-disabled` khi cuộn bằng phím mũi tên;
- băng chuyền ngừng tự chuyển khi người dùng bật chế độ giảm chuyển động (`prefers-reduced-motion`).

Các thay đổi hiệu năng giữ nguyên toàn bộ thuộc tính `alt`, `aria-*`, `inert` và `hidden` có sẵn. Vì vậy điểm Accessibility không đổi.

## 7.4. Kết quả Best Practices

Bản gốc đạt **96** điểm Best Practices (CLI). Lý do duy nhất là mục `errors-in-console` không đạt: console ghi 6 lỗi "Failed to load resource: the server responded with a status of 404 (Not Found)". Báo cáo không ghi đường dẫn của các tài nguyên lỗi, nên nhóm chưa xác định được chính xác tài nguyên nào gây ra.

Từ sau đợt tối ưu thứ nhất, điểm Best Practices là **100** ở mọi lượt đo (CLI), và DevTools cũng ghi 100 (DT). Cả 19 mục kiểm tra có kết quả đều đạt. Đáng chú ý là:

- không có lỗi trong console;
- không dùng API đã bị loại bỏ (`deprecations`) và không dùng cookie bên thứ ba;
- ảnh hiển thị đúng tỉ lệ (`image-aspect-ratio`) và đủ độ phân giải (`image-size-responsive`);
- có khai báo `doctype` và bảng mã ký tự.

Script kiểm tra chức năng trên bản cuối cũng xác nhận console không có lỗi hay cảnh báo ở trang chủ và 7 trang khác dùng chung layout.

Mục `is-on-https` đạt vì Chrome coi `localhost` là nguồn an toàn. Khi triển khai thật trên tên miền riêng, website vẫn cần chứng chỉ HTTPS để giữ mục này.

## 7.5. Kết quả SEO

Trang chủ đạt **100** điểm SEO ở mọi lượt đo (CLI, DT). Cả 9 mục kiểm tra tự động đều đạt:

- trang cho phép công cụ tìm kiếm thu thập (`is-crawlable`) và trả mã HTTP thành công;
- có thẻ `<title>` và `meta description`;
- chữ trong liên kết có nghĩa, mọi liên kết thu thập được;
- `robots.txt` hợp lệ, ảnh có `alt`, khai báo `hreflang` hợp lệ.

Một mục không áp dụng. Riêng dữ liệu có cấu trúc (`structured-data`) thì Lighthouse không chấm tự động.

Nội dung thẻ tiêu đề và mô tả được sinh từ layout chung `resources/views/layouts/app.blade.php`. Các thẻ Open Graph cũng được khai báo sẵn. Thẻ `canonical` đang để trống có chủ đích, chờ khi cửa hàng có tên miền riêng. Các thay đổi hiệu năng không đụng tới phần này.

## 7.6. Phân tích các vấn đề được Lighthouse phát hiện

### 7.6.1. Vấn đề ở bản gốc

Báo cáo CLI của bản gốc (cấu hình B, lượt 1) cho thấy vấn đề lớn nhất là dung lượng tài nguyên:

- **Ảnh quá nặng.** Mục `image-delivery-insight` ước có thể tiết kiệm **11.096 KiB**. Ảnh lớn nhất là `banner/banner2.png` (2.215.633 byte), sau đó đến ảnh sản phẩm `Bioderma Sensibio H2O - Chai 500ml.png` (1.881.415 byte) và ảnh nền `background/background2.png` (1.715.382 byte). Các ảnh của slide chưa hiển thị cũng tải ngay từ đầu.
- **Không có cache cho tệp tĩnh.** Mục `cache-insight` ước tiết kiệm **12.427 KiB**, vì mọi ảnh và font đều có thời gian cache bằng 0.
- **CSS chặn hiển thị và CSS thừa.** Trang phải tải hai tệp CSS trước khi vẽ: `app.css` (180.643 byte) và `motion.css` (25.981 byte). Lighthouse ước có thể tiết kiệm 680 ms nếu bỏ được phần chặn này. Ngoài ra, 64% nội dung `app.css` và 91% nội dung `motion.css` không được dùng trên trang chủ.
- **Phản hồi máy chủ chậm.** Thời gian phản hồi HTML là 700 ms ở cấu hình B và 7.270 ms ở cấu hình A.
- **Hệ quả:** LCP lên tới 28,7–31,7 s.

### 7.6.2. Vì sao điểm giảm từ 64 xuống 46 sau đợt tối ưu thứ nhất

Đợt một giảm dung lượng tải từ 12.519 KB xuống khoảng 890 KB, nhưng điểm DevTools lại giảm. Nhóm phân tích trace DevTools `Test-lan-1.json` (Trace) và các trace CLI có lấy mẫu CPU, tìm ra bốn nguyên nhân.

**1. Bố cục toàn trang bị tính lại mỗi khi font tải xong.** Trace của thành viên nhóm có:

- một tác vụ 495 ms trước FCP, trong đó 386,8 ms là Layout;
- một tác vụ 496 ms sau FCP, trong đó 436,8 ms là Layout của toàn tài liệu (882/882 đối tượng).

Trace có lấy mẫu CPU cho thấy thời gian Layout chủ yếu dành cho việc định hình chữ (`InlineNode::ShapeTextIncludingFirstLine`, 174 ms qua 229 lần gọi) và tạo dữ liệu font (`FontCache::GetFontPlatformData`, 88 ms). Mỗi tệp font web tải xong khiến toàn bộ chữ được tính lại (sự kiện "Fonts changed" trên 868 đối tượng).

Ở bản gốc, font tải xong rất muộn (khoảng 3,7 s), nên lượt tính lại này rơi vào giai đoạn chưa tính TBT. Sau đợt một, font tải sớm hơn nhiều, nên lượt tính lại rơi ngay sau FCP và được cộng vào TBT. Điều này giải thích vì sao TBT tăng từ 0 lên 1.190 ms dù trang đã nhẹ hơn.

**2. Bố cục bị ép tính lại trong mã JavaScript (forced reflow).** Hàm xử lý sự kiện `pageshow` trong `resources/js/page-controls.js` đọc `window.scrollY` ngay khi trang hiện ra. Thao tác này buộc trình duyệt tính lại bố cục toàn trang ngay lập tức: 74,1 ms trong trace của thành viên nhóm (Trace) và 301,1 ms trong trace CLI ở cấu hình A. Lighthouse cũng báo mục `forced-reflow-insight` không đạt.

**3. Tải cả tệp font nghiêng chỉ cho 7 ký tự.** Nhóm kiểm tra kiểu chữ tính toán của mọi phần tử, kể cả `::before`, `::after` và `::marker`. Kết quả: chỉ duy nhất `span.home-offers-badge` với dòng chữ "HOT SALE" dùng Inter nghiêng, và DevTools ghi chỉ có 7 glyph được vẽ bằng font này. Thế nhưng trình duyệt vẫn phải tải tệp nghiêng 160 KB và tính lại bố cục thêm một lần khi tệp này tải xong.

**4. Máy chủ phát triển chậm.** Trong trace của thành viên nhóm, HTML bắt đầu phản hồi sau khoảng 1.013 ms. CSS và ảnh LCP còn phải chờ thêm khoảng 640 ms (Trace).

Nhóm đo thời gian từng phần trong xử lý PHP. Request đầu tiên của tiến trình PHP mất 436,6 ms cho phần xử lý request. Request này giống mọi request khi không có OPcache, vì không có bộ nhớ đệm mã PHP:

| Phần xử lý                          | Thời gian |
| ----------------------------------- | --------: |
| Khởi động kernel đến khi khớp route |    257 ms |
| Controller và truy vấn              |    113 ms |
| Render Blade                        |     67 ms |

Riêng 9 truy vấn cơ sở dữ liệu chỉ mất 12,4 ms. Khi mã PHP đã nạp sẵn, cùng request chỉ còn 84–110 ms. Như vậy phần lớn thời gian chờ là thời gian dịch lại mã PHP ở mỗi request, không phải thời gian truy vấn.

Đo bằng HTTP cũng cho thấy `php artisan serve` xử lý từng request một. Khi gửi song song với HTML, CSS và ảnh phải chờ trung vị khoảng 616 ms. Trên Apache, con số này chỉ còn 6–14 ms.

### 7.6.3. Vấn đề còn lại ở bản cuối cùng

Báo cáo CLI của bản cuối vẫn còn một số mục chưa đạt:

| Vấn đề                               | Trên `artisan serve` + OPcache                              | Trên Apache + gzip                   |
| ------------------------------------ | ----------------------------------------------------------- | ------------------------------------ |
| CSS trang chủ chặn hiển thị          | 154.695 byte, chưa nén, Lighthouse ước mất 905 ms           | 31.219 byte nén gzip, ước mất 306 ms |
| CSS không dùng (`unused-css-rules`)  | 87 KiB (57% tệp)                                            | 17 KiB (57% tệp sau nén)             |
| Thời gian cache tệp tĩnh             | Không có, có thể tiết kiệm 628 KiB                          | 1 ngày, có thể tiết kiệm 202 KiB     |
| Ảnh còn có thể nén hoặc thu nhỏ thêm | 175 KiB (lớn nhất: `health/cancer-guide.webp`, 43.056 byte) | 175 KiB                              |
| Thời gian luồng chính                | 3,2 s (Style & Layout 1,85 s)                               | 2,7 s (Style & Layout 1,63 s)        |

Phân tích LCP trên `artisan serve` cho thấy ảnh LCP tải rất nhanh:

| Thành phần của LCP          | Thời gian |
| --------------------------- | --------: |
| Thời gian đến byte đầu tiên |    177 ms |
| Chờ trước khi tải ảnh       |     25 ms |
| Tải ảnh                     |     26 ms |
| Chờ đến lúc ảnh được vẽ     |    486 ms |

Phần lớn thời gian nằm ở bước cuối, khi ảnh đã có nhưng trình duyệt còn phải chờ CSS chặn hiển thị và lượt tính bố cục đầu tiên. Lighthouse cũng xác nhận ảnh LCP được khai báo đúng: có sẵn trong HTML ban đầu, dùng `fetchpriority="high"` và không bị tải lười.

## 7.7. Giải pháp cải thiện

Các giải pháp được chia thành ba đợt. Sau mỗi thay đổi, nhóm đo A/B riêng rồi mới quyết định giữ hay gỡ.

### 7.7.1. Đợt 1: giảm dung lượng tài nguyên

Theo `OPTIMIZATION_REPORT.md`, đợt một gồm các thay đổi sau:

- Chuyển ảnh nền, banner, ảnh sản phẩm và ảnh bài viết sang WebP, kèm nhiều cỡ ảnh. Ví dụ, ảnh nền LCP giảm từ 782,66 KB (PNG) còn 5,23 KB (WebP) mà vẫn giữ kích thước 1452 × 720 px.
- Đưa các slide chưa hiển thị vào thẻ `template`. Ảnh của các slide này chỉ được nạp trước khoảng 1 giây trước khi slide tự chuyển, hoặc khi người dùng bấm mũi tên.
- Tạo tệp CSS và JS riêng cho trang chủ. CSS chặn hiển thị giảm từ khoảng 206 KB xuống 154 KB.
- Tạo font subset cho bảng chữ Latin và tiếng Việt, dùng kèm `unicode-range`.
- Thêm nén gzip và `Cache-Control` cho tệp tĩnh trong `public/.htaccess`.

### 7.7.2. Đợt 2: sửa nguyên nhân gây tác vụ dài

1. **Bỏ forced reflow ở nút "Về đầu trang"** (`resources/js/page-controls.js`). Hàm xử lý `pageshow` không đọc `window.scrollY` ngay nữa mà đợi sau khung hình kế tiếp (`requestAnimationFrame` kết hợp `setTimeout`). Nút vẫn ẩn sẵn trong HTML ban đầu. Sau thay đổi, Lighthouse không còn báo mục nào trong `forced-reflow-insight`.
2. **Gom các lần đọc kích thước trước các lần ghi ở dải sản phẩm** (`resources/js/home-offers.js`). Hai dải Flash Sale và Bán chạy dùng chung một `ResizeObserver`. Mã đọc `scrollWidth`, `clientWidth`, `scrollLeft` của mọi dải trước rồi mới ghi, và chỉ ghi `hidden` hay `aria-disabled` khi giá trị thực sự thay đổi. Thời gian tính bố cục bắt buộc trong hàm callback giảm từ khoảng 5,9 ms xuống 2,4 ms.
3. **Tạo font nghiêng riêng cho chữ in hoa** (`resources/css/fonts.css`, tệp mới `resources/fonts/InterVariable-Italic-caps.woff2`). Nhóm cắt từ tệp nghiêng hiện có một subset chỉ gồm dấu cách và các chữ A–Z, giữ nguyên trục độ đậm. Dung lượng giảm từ 160.316 byte xuống 13.284 byte. Tệp này được khai báo bằng một `@font-face` riêng với `unicode-range: U+0020, U+0041-005A`; các ký tự nghiêng khác, nếu có, vẫn dùng subset cũ. Ảnh chụp dòng chữ "HOT SALE" ở 1440 px trùng khớp từng byte với bản cũ. Ở 412 px, 687 trên 10.640 điểm ảnh lệch tối đa 1/255 về màu, mắt thường không nhận ra.
4. **Nén HTML trên Apache** (`public/.htaccess`). Thêm `text/html` và `application/json` vào danh sách nén. HTML trang chủ giảm từ khoảng 77 KB xuống khoảng 12 KB.
5. **Bỏ truy vấn danh mục lặp** (`app/Providers/AppServiceProvider.php`). Thanh đầu trang và chân trang dùng chung kết quả của một lần truy vấn danh mục trong mỗi request. Số truy vấn của trang chủ giảm từ 9 xuống 8, kết quả hiển thị giữ nguyên.

### 7.7.3. Đợt 2b: tối ưu cho `php artisan serve`

1. **Bật OPcache** trong `C:\xampp\php\php.ini`, có sao lưu bản cũ thành `php.ini.bak-before-opcache`. Thời gian đến byte đầu tiên của HTML trên `artisan serve` giảm từ trung vị 598–619 ms xuống 87 ms (7 vòng đo).
2. **Nén HTML ngay trong Laravel.** Middleware mới `app/Http/Middleware/CompressHtmlResponse.php`, đăng ký trong `bootstrap/app.php`, nén gzip các phản hồi `text/html` lớn hơn 1 KB khi trình duyệt hỗ trợ. Phản hồi giữ nguyên `Cache-Control: no-cache, private` và thêm `Vary: Accept-Encoding`. HTML trang chủ còn 11 KB thay vì 77 KB. Nhóm thêm tệp kiểm thử `tests/Feature/HtmlCompressionTest.php` cho middleware này.

### 7.7.4. Các phương án đã thử nhưng không giữ

Một số phương án được thử, đo, rồi gỡ bỏ vì không cải thiện được hoặc gây rủi ro cho giao diện:

| Phương án                                                           | Kết quả đo                                          | Lý do gỡ                                                                                 |
| ------------------------------------------------------------------- | --------------------------------------------------- | ---------------------------------------------------------------------------------------- |
| Preload font Inter thường                                           | Trung vị 40 (cấu hình A), không đổi                 | Trình duyệt vẫn tính lại bố cục toàn trang sau khi font sẵn sàng                         |
| Preload kèm `document.fonts.load()`                                 | Chỉ 1/3 lượt dùng được Inter ngay ở lượt bố cục đầu | Kết quả phụ thuộc thời điểm, không ổn định                                               |
| `font-display: optional` kèm preload                                | Trung vị 70, TBT 840 ms                             | Không tốt hơn; trên mạng chậm có thể hiển thị font dự phòng suốt lần xem đầu             |
| `content-visibility: auto` cho các khối bên dưới                    | Trung vị 69; dung lượng giảm 88 KB                  | Không vượt được mức dao động; có rủi ro với chiều cao trang và các anchor                |
| Bỏ `catalog.css`, `sale.css`, `transactions.css` khỏi CSS trang chủ | CSS giảm từ 154 KB xuống 110 KB, trung vị 71        | Lợi ích nằm trong mức dao động; phải chuyển nhiều quy tắc CSS để giữ đúng thứ tự cascade |

### 7.7.5. Kiểm tra sau tối ưu

- Lệnh `npm.cmd run build` chạy thành công.
- Bộ kiểm thử Laravel đạt **128/128**, với 1.845 xác nhận.
- Script kiểm tra chức năng tự động đạt **63/63** trên cả Apache và `artisan serve`, ở các độ rộng 390, 412 và 1440 px. Script kiểm tra:
    - nút "Về đầu trang" khi cuộn, khi mở URL có `#`, khi reload giữa trang, khi quay lại bằng lịch sử và từ BFCache, khi dùng bàn phím, và khi bật chế độ giảm chuyển động;
    - toàn bộ slide và chế độ tự chuyển;
    - mũi tên của hai dải sản phẩm, kể cả khi thay đổi kích thước cửa sổ;
    - ảnh tải lười, menu mobile và hộp chat;
    - màu thanh trình duyệt (`theme-color`);
    - 7 trang khác dùng chung layout.
- Console không có lỗi hay cảnh báo.

## 7.8. So sánh kết quả trước và sau tối ưu

**Bảng 7.2. Điểm Lighthouse theo từng giai đoạn**

| Giai đoạn                           | Nguồn                            | Performance | Accessibility | Best Practices |  SEO |
| ----------------------------------- | -------------------------------- | ----------: | ------------: | -------------: | ---: |
| Bản gốc `2bf60ad`                   | DT                               |          64 |          100¹ |           100¹ | 100¹ |
| Bản gốc `2bf60ad`                   | CLI, cấu hình B, trung vị 3 lượt |          58 |           100 |             96 |  100 |
| Sau đợt 1                           | DT                               |          46 |           100 |            100 |  100 |
| Sau đợt 2, `artisan serve`          | DT                               |          70 |           100 |            100 |  100 |
| Bản cuối, `artisan serve` + OPcache | CLI, cấu hình B, trung vị 8 lượt |        68,5 |           100 |            100 |  100 |
| Bản cuối, Apache + OPcache + gzip   | CLI, cấu hình B, trung vị 3 lượt |      **87** |           100 |            100 |  100 |

¹ Lấy từ cột "Trước" trong bảng kết quả đợt 1 của `OPTIMIZATION_REPORT.md`. Báo cáo DevTools gốc chỉ được cung cấp các chỉ số Performance. Ở cùng bản mã nguồn, CLI ghi Best Practices 96, nên số 100 này cần đối chiếu lại nếu dùng làm số chính thức.

**Bảng 7.3. So sánh chỉ số chi tiết (CLI, cấu hình B, trung vị)**

| Chỉ số                         | Bản gốc `2bf60ad` | Bản cuối, `artisan serve` (lần đo 1) | Bản cuối, Apache |
| ------------------------------ | ----------------: | -----------------------------------: | ---------------: |
| Performance                    |                58 |                                   76 |               87 |
| FCP                            |            1,82 s |                               1,28 s |           1,19 s |
| LCP                            |           28,67 s |                               3,92 s |           1,75 s |
| TBT                            |            572 ms |                               420 ms |           221 ms |
| Speed Index                    |            3,45 s |                               1,53 s |           1,47 s |
| CLS                            |                 0 |                                    0 |                0 |
| Dung lượng tải                 |         12.519 KB |                               648 KB |           525 KB |
| Số request (lượt 1)            |       29 (19 ảnh) |                          22 (15 ảnh) |      22 (15 ảnh) |
| Thời gian luồng chính (lượt 1) |             4,3 s |                                3,2 s |            2,7 s |

So với bản gốc, bản cuối chạy trên Apache có:

- dung lượng tải giảm từ 12.519 KB xuống 525 KB, tức khoảng 95,8%;
- LCP giảm từ 28,67 s xuống 1,75 s;
- TBT giảm từ 572 ms xuống 221 ms;
- Speed Index giảm từ 3,45 s xuống 1,47 s.

Ba tiêu chí Accessibility, SEO và CLS giữ nguyên mức tối đa trong suốt quá trình tối ưu. Best Practices tăng từ 96 lên 100 vì console không còn lỗi.

Kết quả cũng cho thấy hai giới hạn. Thứ nhất, `php artisan serve` chưa đạt ổn định mốc 80. Các lượt đo trên bản cuối dao động 64–84, trung vị 68,5. Nguyên nhân chính là:

- máy chủ dựng sẵn của PHP không nén được tệp CSS 154 KB, khiến CSS chặn hiển thị ước mất 905 ms;
- máy chủ chỉ xử lý từng request một;
- TBT phụ thuộc vào mức tải CPU của máy đo.

Thứ hai, điểm Lighthouse ở chế độ mô phỏng phụ thuộc vào máy đo và môi trường. Cấu hình mặc định của Chrome headless trên máy này cho điểm thấp hơn cấu hình B khoảng 30–40 điểm, chỉ vì tác vụ chờ GPU.

Từ đó, nhóm rút ra hai kết luận:

- Để website đạt và giữ mức Performance trên 80, nên triển khai qua máy chủ có OPcache, nén gzip và cache tệp tĩnh, như Apache đã dùng trong phép đo đối chứng.
- Khi đo bằng DevTools, nên dùng cửa sổ ẩn danh không có tiện ích, đóng bớt ứng dụng chạy nền, và đo nhiều lượt rồi lấy trung vị.

Các bước tiếp theo nếu cần tăng điểm thêm gồm: tách phần CSS không dùng trên trang chủ (57% tệp hiện tại), tăng thời gian cache cho tệp tĩnh có hash, và thu nhỏ thêm một số ảnh mà Lighthouse còn báo (175 KiB).

---

_Nguồn số liệu: báo cáo Lighthouse JSON và trace lưu tại `%TEMP%\g10perf\lh\` (các nhóm `old-2bf60ad`, `ng-old-2bf60ad`, `baseline`, `ng-final-artisan`, `ng-f2-artisan`, `ng-f3-artisan`, `ng-final2-artisan`, `ng-final-apache`, `ng-f2-apache`); trace DevTools `Test-lan-1.json`; kết quả DevTools do thành viên nhóm cung cấp; chi tiết kỹ thuật trong `OPTIMIZATION_REPORT.md`._
