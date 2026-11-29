<?php

use App\Models\Post;

return [
    Post::CANCER_GUIDE_COVER => [
        'title' => 'Hiểu về ung thư từ A–Z',
        'topic' => 'Kiến thức sức khỏe',
        'layout' => 'feature',
        'summary' => 'Ung thư là tên gọi chung của nhiều bệnh. Bài viết giải thích cách ung thư phát triển, ai nên trao đổi về tầm soát và người bệnh có thể được hỗ trợ ra sao trong quá trình điều trị.',
        'sections' => [
            [
                'id' => 'tong-quan',
                'title' => 'Tổng quan về ung thư',
                'text' => 'Ung thư bắt đầu khi các tế bào bất thường tăng sinh mất kiểm soát. Chúng có thể xâm lấn mô lân cận hoặc lan đến bộ phận khác của cơ thể. Sự lan rộng này được gọi là di căn.',
            ],
            [
                'id' => 'cac-loai-ung-thu',
                'title' => 'Các loại ung thư',
                'text' => 'Tên gọi ung thư thường dựa vào cơ quan hoặc loại tế bào nơi bệnh bắt đầu. Ung thư vú, phổi, đại trực tràng và gan là những ví dụ. Bệnh bạch cầu là nhóm ung thư bắt đầu ở mô tạo máu. Xác định loại ung thư giúp bác sĩ lựa chọn phương pháp điều trị phù hợp.',
            ],
            [
                'id' => 'tam-soat-ung-thu',
                'title' => 'Tầm soát và phát hiện sớm',
                'text' => 'Tầm soát nhằm phát hiện dấu hiệu của một số loại ung thư hoặc tổn thương tiền ung thư ở người chưa có triệu chứng. Ví dụ, xét nghiệm HPV có thể dùng để tầm soát ung thư cổ tử cung và chụp nhũ ảnh có thể dùng để tầm soát ung thư vú. Hãy hỏi cơ sở y tế về xét nghiệm và thời điểm phù hợp với tuổi, tiền sử gia đình và các yếu tố nguy cơ của bạn.',
                'after' => 'Nếu nhận thấy thay đổi bất thường kéo dài, chẳng hạn như khối u mới xuất hiện, chảy máu bất thường hoặc sụt cân không rõ nguyên nhân, hãy đi khám để được đánh giá. Các triệu chứng này có thể do nhiều nguyên nhân.',
            ],
            [
                'id' => 'phong-ngua-ung-thu',
                'title' => 'Giảm nguy cơ ung thư',
                'text' => 'Bạn có thể giảm nguy cơ bằng cách tránh thuốc lá và khói thuốc, hạn chế rượu bia, vận động đều đặn, duy trì cân nặng phù hợp và bảo vệ da khỏi tia UV. Tiêm vắc xin viêm gan B và HPV theo khuyến cáo giúp phòng các nhiễm trùng liên quan đến một số loại ung thư.',
            ],
            [
                'id' => 'dieu-tri-ung-thu',
                'title' => 'Điều trị ung thư',
                'text' => 'Phác đồ phụ thuộc vào loại ung thư, mức độ lan rộng và sức khỏe của người bệnh. Tùy trường hợp, bác sĩ có thể đề xuất phẫu thuật, xạ trị, điều trị bằng thuốc hoặc kết hợp nhiều phương pháp. Người bệnh có thể hỏi về mục tiêu điều trị, tác dụng phụ và lịch theo dõi.',
            ],
            [
                'id' => 'cham-soc-ho-tro',
                'title' => 'Chăm sóc hỗ trợ',
                'text' => 'Kiểm soát triệu chứng, tư vấn dinh dưỡng và hỗ trợ tâm lý có thể giúp cải thiện chất lượng cuộc sống trong thời gian điều trị. Người bệnh và gia đình có thể trao đổi với nhóm điều trị về những khó khăn trong sinh hoạt hằng ngày và các dịch vụ hỗ trợ phù hợp.',
            ],
        ],
        'content' => "Ung thư là tên gọi chung của nhiều bệnh xảy ra khi tế bào bất thường tăng sinh mất kiểm soát. Phát hiện sớm có thể cải thiện kết quả điều trị đối với nhiều loại ung thư.\n\nTầm soát áp dụng cho một số loại ung thư ở người chưa có triệu chứng. Tuổi và các yếu tố nguy cơ giúp nhân viên y tế xác định ai nên tầm soát. Điều trị và chăm sóc hỗ trợ được lựa chọn theo tình trạng của từng người bệnh.",
        'source_name' => 'Tổ chức Y tế Thế giới (WHO) — Tổng quan về ung thư',
        'source_url' => 'https://www.who.int/news-room/fact-sheets/detail/cancer',
        'extra_sources' => [
            'WHO — Hướng dẫn về tầm soát ung thư' => 'https://www.who.int/publications/i/item/9789289057561',
            'Viện Ung thư Quốc gia Hoa Kỳ (NCI) — Các dấu hiệu và triệu chứng' => 'https://www.cancer.gov/about-cancer/diagnosis-staging/symptoms',
        ],
        'photo_alt' => 'Kỹ thuật viên quan sát mẫu qua kính hiển vi trong phòng nghiên cứu ung thư',
        'photo_credit' => 'National Cancer Institute (Unsplash)',
        'photo_url' => 'https://unsplash.com/photos/man-looking-at-microscope-rHfsPolwIgk',
    ],
    '/images/health/walking.jpg' => [
        'title' => 'Đi bộ nhanh bao nhiêu phút mỗi tuần?',
        'topic' => 'Vận động',
        'summary' => 'Với 30 phút đi bộ nhanh trong 5 ngày, bạn có thể đạt mốc 150 phút vận động cường độ vừa mỗi tuần. Có thể chia thời gian này thành những buổi ngắn hơn.',
        'caption' => 'Một buổi đi bộ cùng người thân cũng có thể tính vào tổng thời gian vận động trong tuần.',
        'sections' => [
            [
                'title' => 'Người trưởng thành cần vận động bao lâu?',
                'text' => 'WHO khuyến nghị người trưởng thành dành 150–300 phút mỗi tuần cho vận động aerobic cường độ vừa. Nếu vận động mạnh, thời lượng tương ứng là 75–150 phút. Đi bộ nhanh là một cách để tích lũy số phút ở cường độ vừa.',
            ],
            [
                'title' => 'Làm sao biết mình đang đi đủ nhanh?',
                'text' => 'Hãy thử nói một câu khi đang đi. Ở cường độ vừa, bạn thở nhanh hơn, vẫn nói chuyện được nhưng khó hát trọn một bài. Cùng một tốc độ có thể nhẹ với người này và khá nặng với người khác.',
            ],
            [
                'title' => 'Hai cách chia 150 phút đi bộ',
                'columns' => ['Lịch gợi ý', 'Thời lượng mỗi ngày', 'Tổng mỗi tuần'],
                'rows' => [
                    ['5 ngày trong tuần', '1 buổi × 30 phút', '150 phút'],
                    ['5 ngày trong tuần', '2 buổi × 15 phút', '150 phút'],
                ],
            ],
            [
                'title' => 'Bắt đầu và giữ nhịp đi bộ',
                'steps' => [
                    'Chọn quãng đường' => 'Bắt đầu bằng đoạn đường quen thuộc mà bạn có thể đi thoải mái.',
                    'Tăng dần thời gian' => 'Khi đã quen, đi thêm vài phút mỗi buổi rồi tăng dần số buổi trong tuần.',
                    'Ghi số phút' => 'Cuối tuần, cộng thời gian đã đi ở cường độ vừa để điều chỉnh lịch tuần tới.',
                ],
                'note' => 'Ngoài vận động aerobic, WHO khuyến nghị tập cho các nhóm cơ lớn ít nhất 2 ngày mỗi tuần.',
            ],
        ],
        'extra_sources' => [
            'CDC · Nhận biết cường độ vận động' => 'https://www.cdc.gov/physical-activity-basics/measuring/index.html',
        ],
        'content' => "Đi bộ nhanh là một cách để người trưởng thành tăng vận động. WHO khuyến nghị 150–300 phút vận động aerobic cường độ vừa mỗi tuần, hoặc 75–150 phút cường độ mạnh, hoặc kết hợp tương đương.\n\nBạn có thể bắt đầu bằng những buổi đi bộ ngắn rồi tăng dần. Ví dụ, đi bộ nhanh 30 phút trong 5 ngày giúp đạt mốc 150 phút. WHO cũng khuyến nghị tập tăng sức mạnh cho các nhóm cơ lớn ít nhất 2 ngày mỗi tuần.",
        'source_name' => 'Tổ chức Y tế Thế giới (WHO)',
        'source_url' => 'https://www.who.int/europe/news-room/fact-sheets/item/physical-activity',
        'photo_alt' => 'Hai người đi bộ trên lối mòn trong công viên',
        'photo_credit' => 'Bill Branson / National Cancer Institute (public domain)',
        'photo_url' => 'https://commons.wikimedia.org/wiki/File:Couple_walking_in_park.jpg',
    ],
    '/images/health/handwashing.jpg' => [
        'title' => 'Rửa tay đúng cách trong 5 bước',
        'topic' => 'Vệ sinh cá nhân',
        'summary' => 'Dành ít nhất 20 giây chà tay với xà phòng. Kẽ ngón, mu bàn tay và vùng dưới móng đều cần được làm sạch trước khi xả nước.',
        'caption' => 'Dùng nước sạch đang chảy để làm ướt tay và xả sạch xà phòng.',
        'sections' => [
            [
                'title' => 'Khi nào cần rửa tay?',
                'text' => 'Từ tay, mầm bệnh có thể theo thức ăn vào miệng hoặc lây sang người khác. Hãy rửa tay vào những thời điểm dễ xảy ra lây nhiễm trong sinh hoạt.',
                'columns' => ['Trước khi', 'Sau khi'],
                'rows' => [
                    ['Ăn hoặc chuẩn bị thức ăn', 'Đi vệ sinh, thay tã cho trẻ'],
                    ['Chăm sóc vết thương', 'Ho, hắt hơi hoặc xì mũi'],
                    ['Chăm người bị nôn hoặc tiêu chảy', 'Chạm vào rác hoặc vật nuôi'],
                ],
            ],
            [
                'title' => 'Năm bước rửa tay với xà phòng',
                'steps' => [
                    'Làm ướt' => 'Đưa hai tay dưới vòi nước sạch rồi lấy xà phòng.',
                    'Tạo bọt' => 'Xoa cả lòng bàn tay, mu bàn tay, kẽ ngón và vùng dưới móng.',
                    'Chà tay' => 'Tiếp tục chà đều các bề mặt trong ít nhất 20 giây.',
                    'Xả sạch' => 'Rửa trôi bọt xà phòng dưới vòi nước sạch.',
                    'Làm khô' => 'Lau tay bằng khăn sạch hoặc dùng máy sấy tay.',
                ],
            ],
            [
                'title' => 'Khi chưa có xà phòng và nước sạch',
                'text' => 'Có thể dùng dung dịch sát khuẩn tay chứa ít nhất 60% cồn. Kiểm tra nồng độ trên nhãn khi chọn sản phẩm.',
            ],
        ],
        'content' => "Rửa tay bằng xà phòng và nước sạch chảy giúp giảm lây lan mầm bệnh. Hãy rửa tay trước khi ăn hoặc chuẩn bị thức ăn, sau khi đi vệ sinh và sau khi ho, hắt hơi hoặc xì mũi.\n\nLàm ướt tay, xoa xà phòng lên lòng bàn tay, mu bàn tay, kẽ ngón và dưới móng. Chà ít nhất 20 giây, xả sạch dưới vòi nước rồi lau khô bằng khăn sạch hoặc máy sấy tay. Khi thiếu xà phòng và nước, có thể dùng dung dịch sát khuẩn chứa ít nhất 60% cồn.",
        'source_name' => 'Trung tâm Kiểm soát và Phòng ngừa Dịch bệnh Hoa Kỳ (CDC)',
        'source_url' => 'https://www.cdc.gov/clean-hands/about/',
        'photo_alt' => 'Một người rửa tay dưới vòi nước',
        'photo_credit' => 'Kimberly Smith và Christine Ford / CDC (public domain)',
        'photo_url' => 'https://commons.wikimedia.org/wiki/File:Person_washing_hands.jpg',
    ],
    '/images/health/blood-pressure.jpg' => [
        'title' => 'Cách đo huyết áp tại nhà để kết quả đáng tin cậy hơn',
        'topic' => 'Sức khỏe tim mạch',
        'summary' => 'Ngồi nghỉ 5 phút, quấn vòng bít vừa bắp tay và đo hai lần cách nhau 1 phút. Ghi lại cả hai kết quả để bác sĩ theo dõi huyết áp của bạn qua nhiều ngày.',
        'caption' => 'Chọn máy đo bắp tay đã được kiểm định độ chính xác. Đo chu vi bắp tay để chọn vòng bít vừa với tay bạn.',
        'sections' => [
            [
                'title' => 'Vì sao cần đo huyết áp tại nhà?',
                'text' => 'Một số người có huyết áp cao tại phòng khám trong khi các lần đo ngoài phòng khám thấp hơn. Hiện tượng này được gọi là tăng huyết áp áo choàng trắng. Nhật ký đo tại nhà giúp bác sĩ so sánh hai bối cảnh và theo dõi đáp ứng với điều trị.',
            ],
            [
                'title' => 'Chuẩn bị trước khi đo',
                'columns' => ['Nên làm', 'Không nên làm'],
                'rows' => [
                    ['Đi vệ sinh rồi ngồi nghỉ yên ít nhất 5 phút.', 'Hút thuốc, uống cà phê hoặc tập thể dục trong 30 phút trước khi đo.'],
                    ['Để bắp tay trần, chọn ghế có tựa và kê tay lên bàn.', 'Quấn vòng bít qua áo hoặc xắn tay áo quá chặt.'],
                ],
            ],
            [
                'title' => 'Bốn bước đo huyết áp tại nhà',
                'steps' => [
                    'Tư thế' => 'Tựa lưng vào ghế, đặt hai chân phẳng trên sàn. Kê cánh tay sao cho giữa vòng bít ngang tim.',
                    'Vòng bít' => 'Quấn vòng bít lên bắp tay trần, mép dưới ngay phía trên nếp khuỷu. Đặt dấu chỉ vị trí theo hướng dẫn của máy.',
                    'Đo' => 'Bấm nút khởi động, thả lỏng tay và giữ yên lặng. Chờ ít nhất 1 phút rồi đo lần thứ hai.',
                    'Nhật ký' => 'Ghi ngày, giờ, số tâm thu và tâm trương của cả hai lần đo. Ghi thêm nhịp tim nếu máy hiển thị.',
                ],
            ],
            [
                'title' => 'Cách đọc và phân loại chỉ số huyết áp',
                'text' => 'Số trên là áp lực khi tim co bóp (tâm thu). Số dưới là áp lực khi tim nghỉ giữa hai nhịp (tâm trương). Ví dụ, 118/76 mmHg được đọc là “118 trên 76”.',
                'formula' => true,
                'table_caption' => 'Phân loại huyết áp ở người trưởng thành theo Hiệp hội Tim mạch Hoa Kỳ (AHA)',
                'columns' => ['Phân loại', 'Tâm thu (mmHg)', 'Kết hợp', 'Tâm trương (mmHg)'],
                'rows' => [
                    ['Bình thường', '< 120', 'và', '< 80'],
                    ['Huyết áp tăng', '120–129', 'và', '< 80'],
                    ['Tăng huyết áp độ 1', '130–139', 'hoặc', '80–89'],
                    ['Tăng huyết áp độ 2', '≥ 140', 'hoặc', '≥ 90'],
                    ['Tăng huyết áp nghiêm trọng', '> 180', 'hoặc', '> 120'],
                ],
                'after' => 'Nếu hai số thuộc hai mức khác nhau, đọc theo mức cao hơn. Bác sĩ sẽ đánh giá nhiều lần đo trước khi kết luận bạn có tăng huyết áp hay không.',
                'note' => 'Nếu tâm thu trên 180 hoặc tâm trương trên 120 mmHg kèm đau ngực, khó thở, yếu liệt, nhìn mờ hoặc khó nói, hãy gọi 115 ngay. Nếu không có triệu chứng, đợi ít nhất 1 phút rồi đo lại. Liên hệ ngay với nhân viên y tế nếu kết quả vẫn ở mức này.',
            ],
            [
                'title' => 'Những lỗi dễ làm sai kết quả',
                'items' => [
                    'Quấn vòng bít ngoài áo. Theo Hiệp hội Y khoa Hoa Kỳ, lỗi này có thể làm số đo cao thêm 5–50 mmHg, tùy lớp áo.',
                    'Để cánh tay lơ lửng hoặc thấp hơn tim. Hãy kê tay cho thoải mái trước khi bấm máy.',
                    'Bắt chéo chân, nói chuyện hoặc dùng điện thoại trong lúc đo. Đặt hai bàn chân xuống sàn và giữ yên đến khi máy báo xong.',
                ],
            ],
            [
                'title' => 'Lời khuyên từ dược sĩ An Tâm Pharmacy',
                'text' => 'Mang máy và nhật ký đến lần khám tiếp theo để được kiểm tra cách quấn vòng bít và thống nhất lịch đo. Cố gắng đo cùng thời điểm mỗi ngày. Hãy trao đổi với bác sĩ trước khi ngừng thuốc hoặc thay đổi liều.',
            ],
        ],
        'extra_sources' => [
            'Hiệp hội Y khoa Hoa Kỳ (AMA) · Các lỗi khi đo huyết áp' => 'https://www.ama-assn.org/system/files/2019-01/measure-accurately-best-practices.pdf',
        ],
        'content' => "Chọn máy đo bắp tay đã được kiểm định độ chính xác và dùng vòng bít vừa tay. Tránh hút thuốc, uống đồ có caffeine và tập thể dục trong 30 phút trước khi đo.\n\nNgồi nghỉ ít nhất 5 phút. Tựa lưng, đặt bàn chân trên sàn và để cánh tay ngang tim. Quấn vòng bít trên da trần và giữ yên, không nói chuyện. Đo hai lần cách nhau 1 phút, ghi lại cả hai kết quả để trao đổi với bác sĩ. Hỏi ý kiến bác sĩ trước khi thay đổi thuốc huyết áp.",
        'source_name' => 'Hiệp hội Tim mạch Hoa Kỳ (AHA)',
        'source_url' => 'https://www.heart.org/en/health-topics/high-blood-pressure/understanding-blood-pressure-readings/monitoring-your-blood-pressure-at-home/',
        'photo_alt' => 'Vòng bít trên bắp tay và máy đo huyết áp điện tử đặt trên bàn',
        'photo_credit' => 'Beendy234 (CC0 1.0)',
        'photo_url' => 'https://commons.wikimedia.org/wiki/File:Checking_blood_pressure_at_home.jpg',
    ],
];
