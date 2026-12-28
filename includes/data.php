<?php
// Dữ liệu 16 địa danh dùng chung (khớp slug trong includes/header.php)
$allDestinations = [
    // === MIỀN BẮC (5) ===
    'cao-bang' => [
        'slug' => 'cao-bang',
        'name' => 'Cao Bằng',
        'category' => 'Núi rừng & Thác nước',
        'region_key' => 'bac',
        'region' => 'Miền Bắc',
        'best_time' => 'Tháng 8 – Tháng 11',
        'festival' => 'Lễ hội thác Bản Giốc (Tháng 10)',
        'weather_note' => 'Chiều tối se lạnh vùng biên giới, đường đèo có sương mù vào sáng sớm.',
        'summary' => 'Thác Bản Giốc hùng vĩ, hồ Thang Hen xanh biếc và những cung đường đèo biên giới.',
        'image' => 'assets/images/cao-bang.jpg',
        'highlights' => [
            ['name' => 'Thác Bản Giốc', 'desc' => 'Dòng sông Quây Sơn tách thành nhiều tầng nước trắng xóa đổ qua bậc đá vôi sát biên giới, đẹp nhất khi vào thu lúc nước trong xanh và ruộng lúa Trùng Khánh ngả vàng dưới chân thác.'],
            ['name' => 'Động Ngườm Ngao', 'desc' => 'Nằm cách Bản Giốc chỉ vài kilômét, lòng hang sâu với những cột nhũ đá xếp lớp như ruộng bậc thang và đài sen khổng lồ tạo thành nhờ nước nhỏ giọt hàng triệu năm.'],
            ['name' => 'Khu di tích Pác Bó & suối Lê-nin', 'desc' => 'Dòng suối màu xanh ngọc chảy lặng lẽ qua khe đá vôi dưới tán rừng rậm, không khí mát mẻ và rất dễ đi bộ thư giãn vào buổi sáng.'],
            ['name' => 'Hồ Thang Hen', 'desc' => 'Mặt hồ nằm lọt giữa thung lũng núi đá cao, buổi sớm thường có làn sương mỏng là là trên mặt nước phẳng lặng.']
        ],
        'cuisine' => [
            ['name' => 'Bánh cuốn nước xương', 'desc' => 'Khác kiểu chấm nước mắm dưới xuôi, bánh tráng mỏng ăn nóng trong bát nước xương hầm thanh ngọt, thêm chả, trứng lòng đào và măng ớt cay nồng.'],
            ['name' => 'Vịt quay 7 vị & lá mắc mật', 'desc' => 'Vịt thả đồng ướp lá mắc mật tươi cùng gia vị núi rừng rồi quay da giòn sậm màu, thịt bên trong mềm và thơm dịu mùi lá rừng.'],
            ['name' => 'Bánh áp chao', 'desc' => 'Vỏ bột nếp pha khoai sọ chiên phồng vàng rộm, bên trong nhân thịt vịt ướp đậm đà, thường chỉ bán rộ vào mùa lạnh kèm nước mắm chua ngọt.'],
            ['name' => 'Khâu nhục & hạt dẻ Trùng Khánh', 'desc' => 'Ba chỉ hấp cách thủy nhiều giờ đến khi mềm tan cùng khoai môn và gia vị hoa hồi; mùa thu về đừng quên hạt dẻ Trùng Khánh rang nóng bùi béo.']
        ],
        'guide_months' => 'Tháng 8 – 9 nước thác Bản Giốc đổ mạnh, mùa lúa chín ở Trùng Khánh. Tháng 10 – 11 trời tạnh ráo, nước thác trong xanh hơn, thích hợp đi kèm động Ngườm Ngao và Pác Bó.',
        'guide_festivals' => 'Lễ hội du lịch thác Bản Giốc thường tổ chức vào tháng 10; ngoài ra còn có lễ hội Lồng Tồng (xuống đồng) dịp tháng Giêng âm lịch của người Tày, Nùng.',
        'tips' => 'Các điểm tham quan nằm cách xa nhau (từ TP. Cao Bằng lên Bản Giốc gần 90km), nên ở lại tối thiểu 2 ngày 1 đêm và kiểm tra xe kỹ trước khi đi đèo Mã Phục.'
    ],
    'ha-giang' => [
        'slug' => 'ha-giang',
        'name' => 'Hà Giang',
        'category' => 'Núi rừng',
        'region_key' => 'bac',
        'region' => 'Miền Bắc',
        'best_time' => 'Tháng 9 – Tháng 11',
        'festival' => 'Lễ hội hoa tam giác mạch (Tháng 10 – 11)',
        'weather_note' => 'Mùa đông vùng cao nguyên đá lạnh sâu, cần áo giữ ấm và kiểm tra phanh xe kỹ.',
        'summary' => 'Những cung đèo uốn lượn quanh núi đá tai mèo và mùa hoa tam giác mạch nở rộ.',
        'image' => 'assets/images/ha-giang.jpg',
        'highlights' => [
            ['name' => 'Đèo Mã Pí Lèng & hẻm Tu Sản', 'desc' => 'Con đèo bám sát vách đá ở độ cao khoảng 1.200m nhìn thẳng xuống dòng Nho Quế xanh ngọc uốn quanh khe vực sâu giữa hai vách núi dựng đứng.'],
            ['name' => 'Cao nguyên đá Đồng Văn', 'desc' => 'Công viên địa chất toàn cầu với biển đá tai mèo xám ngắt xen lẫn nương ngô, những nếp nhà trình tường vàng đất và hoa tam giác mạch phủ hồng sườn đồi vào cuối thu.'],
            ['name' => 'Phố cổ Đồng Văn', 'desc' => 'Dãy nhà mái ngói âm dương tường đá rêu phong nằm gọn trong thung lũng, tối xuống sáng ánh đèn vàng ấm giữa tiết trời lạnh cao nguyên.'],
            ['name' => 'Cột cờ Lũng Cú', 'desc' => 'Điểm ngắm toàn cảnh vùng biên viễn phía Bắc với những thửa ruộng nhỏ và bản làng Lô Lô Chải nép mình ngay dưới chân núi Rồng.']
        ],
        'cuisine' => [
            ['name' => 'Cháo ấu tẩu', 'desc' => 'Nấu từ củ ấu tẩu ninh kỹ với chân giò và gạo nếp cho vị hơi đăng đắng đầu lưỡi rồi dịu dần, cực ấm bụng vào những đêm lạnh ở Đồng Văn.'],
            ['name' => 'Bánh cuốn trứng', 'desc' => 'Vỏ bánh mỏng tang gói quả trứng gà tươi bên trong, ăn kèm bát nước dùng xương nóng hổi rắc hành hoa và giò chả thay vì nước chấm nguội.'],
            ['name' => 'Thắng cố & rượu ngô', 'desc' => 'Món nấu truyền thống của người Mông từ thịt và nội tạng ngựa cùng thảo quả, quế, hồi dậy mùi cay nồng, thường ăn nóng giữa phiên chợ vùng cao.'],
            ['name' => 'Bánh tam giác mạch & thịt trâu gác bếp', 'desc' => 'Bánh làm từ hạt tam giác mạch xay mịn nướng thơm bùi; thịt trâu ướp gia vị treo gác bếp hun khói dai ngọt, rất hợp làm quà mang về.']
        ],
        'guide_months' => 'Tháng 9 – 10 lúa chín vàng ở Hoàng Su Phì. Tháng 10 – 11 là mùa hoa tam giác mạch trên cao nguyên đá Đồng Văn. Tháng 1 – 3 có hoa đào, hoa mận nở khắp bản làng.',
        'guide_festivals' => 'Lễ hội Hoa Tam Giác Mạch diễn ra vào cuối tháng 10 đến tháng 11 tại Đồng Văn, Mèo Vạc; chợ tình Khâu Vai họp duy nhất vào 27/3 âm lịch hằng năm.',
        'tips' => 'Đường nhiều dốc gắt và cua tay áo, tránh chạy xe máy sau khi trời tối hay lúc mưa; nên đổ xăng ngay tại trung tâm thị trấn và chỉ tự lái khi đã quen đường đèo.'
    ],
    'lao-cai' => [
        'slug' => 'lao-cai',
        'name' => 'Lào Cai',
        'category' => 'Núi rừng & Bản làng',
        'region_key' => 'bac',
        'region' => 'Miền Bắc',
        'best_time' => 'Tháng 9 – Tháng 11 & Tháng 3 – 5',
        'festival' => 'Lễ hội Gầu Tào (Tháng Giêng âm lịch)',
        'weather_note' => 'Sa Pa và Y Tý nhiều mây mù, nhiệt độ xuống thấp vào đêm và mùa đông.',
        'summary' => 'Đỉnh Fansipan, ruộng bậc thang Sa Pa – Y Tý và chợ phiên vùng cao giàu bản sắc.',
        'image' => 'assets/images/lao-cai.jpg',
        'highlights' => [
            ['name' => 'Đỉnh Fansipan & dãy Hoàng Liên Sơn', 'desc' => 'Biển mây trôi ngang tầm mắt quanh quần thể kiến trúc trên cao; vào mùa xuân sườn núi còn rực sắc hoa đỗ quyên cổ thụ.'],
            ['name' => 'Nhà thờ đá & trung tâm Sa Pa', 'desc' => 'Công trình kiến trúc đá mang dáng dấp Gothic xây từ năm 1926 – 1935, là điểm hẹn dạo tối giữa sương mù và các gian đồ nướng nghi ngút khói.'],
            ['name' => 'Thung lũng Mường Hoa & Y Tý', 'desc' => 'Những tầng ruộng bậc thang uốn lượn men theo sườn núi, lấp loáng ánh nước tháng 5 – 6 và rực vàng tháng 9 – 10; riêng Y Tý còn nổi tiếng với biển mây dày và nhà trình tường Hà Nhì.'],
            ['name' => 'Chợ phiên Bắc Hà & Cán Cấu', 'desc' => 'Nơi bà con vùng cao diện trang phục thổ cẩm sặc sỡ mang nông sản, gia súc và đồ thủ công xuống họp vào sáng cuối tuần.']
        ],
        'cuisine' => [
            ['name' => 'Lẩu cá tầm & cá hồi Sa Pa', 'desc' => 'Cá nuôi nước lạnh vùng cao nên thịt săn, ít mỡ, thả vào nồi lẩu chua cay cùng măng rừng và rau cải mèo ăn cực đưa vị trong thời tiết rét.'],
            ['name' => 'Đồ nướng Sa Pa', 'desc' => 'Thịt lợn bản quấn cải mèo, cơm lam, trứng nướng và hạt dẻ bày kín vỉ than hồng quanh khu vực chợ đêm, thơm lừng cả góc phố.'],
            ['name' => 'Thắng cố ngựa Bắc Hà', 'desc' => 'Hương vị nguyên bản nhất ở các phiên chợ sáng Bắc Hà hay Cán Cấu, ăn nóng kèm mèn mén và rau rừng chát nhẹ để cân vị béo.'],
            ['name' => 'Xôi ngũ sắc & lạp xưởng hun khói', 'desc' => 'Hạt xôi nếp nương dẻo nhuộm màu tự nhiên từ lá cẩm, gấc, lá dứa, đi cùng lạp xưởng gác bếp béo ngậy mùi khói củi.']
        ],
        'guide_months' => 'Tháng 3 – 5 tiết trời khô ráo, hoa đỗ quyên nở trên dãy Hoàng Liên Sơn. Tháng 9 – 10 mùa lúa chín vàng ở thung lũng Mường Hoa và Y Tý. Tháng 12 – 2 có thể săn mây nhưng sương mù dày, dễ khuất tầm nhìn.',
        'guide_festivals' => 'Lễ hội Gầu Tào của người Mông vào đầu năm mới âm lịch; chợ phiên Cán Cấu họp sáng thứ Bảy và chợ Bắc Hà họp sáng Chủ nhật hằng tuần.',
        'tips' => 'Lên đỉnh Fansipan gió mạnh và lạnh hơn trung tâm Sa Pa khá nhiều, nên mang áo khoác cản gió và giày bám tốt.'
    ],
    'son-la-yen-bai' => [
        'slug' => 'son-la-yen-bai',
        'name' => 'Sơn La & Yên Bái',
        'category' => 'Cao nguyên & Ruộng bậc thang',
        'region_key' => 'bac',
        'region' => 'Miền Bắc',
        'best_time' => 'Tháng 9 – Tháng 10 & Tháng 1 – 2',
        'festival' => 'Lễ hội khám phá ruộng bậc thang Mù Cang Chải (Tháng 9)',
        'weather_note' => 'Sáng sớm có sương dày trên đèo Khau Phạ và cao nguyên Mộc Châu.',
        'summary' => 'Đồi chè Mộc Châu, mùa hoa mận trắng và ruộng bậc thang Mù Cang Chải uốn lượn.',
        'image' => 'assets/images/son-la-yen-bai.jpg',
        'highlights' => [
            ['name' => 'Ruộng bậc thang Mù Cang Chải', 'desc' => 'Tập trung đẹp nhất tại La Pán Tẩn (đồi Mâm Xôi), Chế Cu Nha và Dế Xu Phình — mùa đổ nước tháng 5 – 6 loang loáng như gương dưới nắng xiên, mùa gặt tháng 9 – 10 phủ kín sắc vàng.'],
            ['name' => 'Đèo Khau Phạ & thung lũng Tú Lệ', 'desc' => 'Cung đèo dài khoảng 30km cao hơn 1.200m vắt ngang đại ngàn, mùa thu còn là điểm bay dù lượn nhìn thẳng xuống cánh đồng lúa chín Tú Lệ bên dưới.'],
            ['name' => 'Săn mây Tà Xùa & hồ Thác Bà', 'desc' => 'Tà Xùa gây ấn tượng với sống lưng khủng long nổi giữa biển mây bình minh; còn hồ Thác Bà rộng gần 20.000 ha với hơn 1.300 đảo đá vôi lớn nhỏ ví như vịnh trên núi.'],
            ['name' => 'Cao nguyên Mộc Châu & Suối Giàng', 'desc' => 'Mộc Châu dịu mắt với đồi chè xanh mướt, hoa cải và hoa mận trắng đầu xuân; Suối Giàng lưu giữ những rừng chè Shan tuyết cổ thụ giữa mây mù.']
        ],
        'cuisine' => [
            ['name' => 'Cốm Tú Lệ', 'desc' => 'Làm thủ công từ giống lúa nếp đặc trưng: lúa vừa gặt được rang rồi giã bằng cối đá, hạt cốm xanh sẫm dẻo thơm, hậu hơi đắng nhẹ rồi ngọt thanh khi ăn kèm chuối hoặc hồng đỏ.'],
            ['name' => 'Măng vầu cuốn thịt', 'desc' => 'Búp măng vầu non thái lát mỏng cuộn thịt băm đậm gia vị rồi hấp hoặc rán chín, giữ trọn độ giòn ngọt đặc trưng của núi rừng.'],
            ['name' => 'Bê chao Mộc Châu', 'desc' => 'Thịt bê non cắt miếng chao nhanh qua chảo dầu nóng cùng sả và gừng để lớp ngoài hơi giòn, bên trong vẫn mềm ngọt, ăn nóng rất bắt vị.'],
            ['name' => 'Chè Shan tuyết Suối Giàng & sữa tươi Mộc Châu', 'desc' => 'Chén trà cổ thụ đắng dịu lúc đầu nhưng đọng hậu ngọt sâu rất lâu; đi Mộc Châu đừng bỏ qua sữa tươi thanh trùng và sữa chua dẻo làm tại chỗ.']
        ],
        'guide_months' => 'Tháng 5 – 6 là mùa nước đổ tại Mù Cang Chải (chụp đẹp nhất 5h30 – 7h sáng) và mùa hái mận Mộc Châu. Tháng 9 – 10 lúa chín rộ. Tháng 11 – 2 hợp săn mây Tà Xùa và ngắm hoa mận, hoa tớ dày.',
        'guide_festivals' => 'Lễ hội Mùa vàng Mù Cang Chải vào tháng 9 (thường có bay dù lượn qua đèo Khau Phạ); Tết Độc lập người Mông tại Mộc Châu vào dịp 1/9 – 2/9.',
        'tips' => 'Mùa lúa chín Mù Cang Chải và mùa hoa mận Mộc Châu rất đông cuối tuần, nên đặt phòng trước ít nhất 2 – 3 tuần.'
    ],
    'ninh-binh' => [
        'slug' => 'ninh-binh',
        'name' => 'Ninh Bình',
        'category' => 'Di sản & Non nước',
        'region_key' => 'bac',
        'region' => 'Miền Bắc',
        'best_time' => 'Tháng 5 – Tháng 6 & Tháng 1 – 3',
        'festival' => 'Lễ hội Hoa Lư (Tháng 3 âm lịch)',
        'weather_note' => 'Mùa hè nắng gắt (có thể trên 35°C) khi ngồi thuyền, nên đi sáng sớm hoặc sau 15h.',
        'summary' => 'Quần thể danh thắng Tràng An, Tam Cốc mùa lúa chín và cố đô Hoa Lư thanh bình.',
        'image' => 'assets/images/ninh-binh.jpg',
        'highlights' => [
            ['name' => 'Quần thể danh thắng Tràng An', 'desc' => 'Hành trình ngồi thuyền nan kéo dài khoảng 3 giờ luồn qua các hang nước tự nhiên và thung lũng đá vôi tĩnh lặng, không gian yên ả và ít ồn ào.'],
            ['name' => 'Tam Cốc – Bích Động', 'desc' => 'Dòng sông Ngô Đồng uốn mình qua ba hang đá và cánh đồng lúa hai bên bờ; sau khi xuống thuyền có thể đạp xe thong thả qua đường làng yên bình và ghé chùa Bích Động.'],
            ['name' => 'Đỉnh Hang Múa', 'desc' => 'Vượt khoảng 500 bậc đá dốc là thu trọn khung cảnh sông Ngô Đồng uốn lượn như dải lụa giữa núi đá vôi — đẹp nhất trước 8h sáng hoặc lúc hoàng hôn.'],
            ['name' => 'Cố đô Hoa Lư & chùa Bái Đính', 'desc' => 'Hoa Lư lưu dấu kinh đô thời Đinh – Tiền Lê với kiến trúc cổ kính; chùa Bái Đính gây ấn tượng bởi quy mô rộng lớn giữa sườn núi (tối có thể dạo phố cổ Hoa Lư bên hồ Kỳ Lân).']
        ],
        'cuisine' => [
            ['name' => 'Thịt dê núi Ninh Bình', 'desc' => 'Dê thả trên núi đá nên thịt săn và ít mùi, chế biến đủ món từ tái chanh, hấp gừng đến nướng tảng, cuốn kèm lá sung, chuối xanh chấm tương bần.'],
            ['name' => 'Cơm cháy giòn rụm', 'desc' => 'Hạt cơm nếp nấu vàng ép khô rồi chiên phồng giòn tan, ăn nóng kèm nước sốt dê đậm đà hoặc phủ ruốc hành phi để mua làm quà.'],
            ['name' => 'Gỏi cá nhệch Kim Sơn', 'desc' => 'Cá nhệch làm sạch thái lát trộn thính gạo thơm, chấm thứ nước chẻo đặc sánh nấu từ xương cá giã nhuyễn, mẻ và gia vị rất đặc trưng.'],
            ['name' => 'Ốc núi & miến lươn', 'desc' => 'Ốc núi chỉ có theo mùa mưa, luộc sả giòn ngọt mùi thảo mộc; buổi sáng ở trung tâm có thể ghé ăn bát miến lươn nước dùng đậm đà ấm bụng.']
        ],
        'guide_months' => 'Tháng 1 – 3 khí hậu mát, thích hợp hành hương chùa Bái Đính và Tràng An. Tháng 5 – 6 là mùa lúa chín vàng hai bên sông Ngô Đồng (Tam Cốc). Mùa thu khô ráo, rất hợp đạp xe và leo Hang Múa.',
        'guide_festivals' => 'Lễ hội chùa Bái Đính khai mạc từ mùng 6 Tết âm lịch; Lễ hội truyền thống cố đô Hoa Lư diễn ra vào đầu tháng 3 âm lịch (mùng 8 – 10/3 âm).',
        'tips' => 'Ở lại khu Tam Cốc 1 đêm sẽ thư thái hơn hẳn so với ở trung tâm thành phố; nhớ mang trang phục lịch sự khi vào chùa Bái Đính, Bích Động và Hoa Lư.'
    ],

    // === MIỀN TRUNG (6) ===
    'quang-binh' => [
        'slug' => 'quang-binh',
        'name' => 'Quảng Bình',
        'category' => 'Hang động & Biển',
        'region_key' => 'trung',
        'region' => 'Miền Trung',
        'best_time' => 'Tháng 4 – Tháng 8',
        'festival' => 'Tuần Văn hóa – Du lịch Đồng Hới (Tháng 4 – 5)',
        'weather_note' => 'Tránh tháng 9 – 11 vì mưa lớn dễ ngập lụt và tạm đóng một số tour hang động.',
        'summary' => 'Vương quốc hang động Phong Nha – Kẻ Bàng, suối nước Moọc và bãi biển Nhật Lệ.',
        'image' => 'assets/images/quang-binh.jpg',
        'highlights' => [
            ['name' => 'Động Phong Nha & Động Thiên Đường', 'desc' => 'Nằm trong vùng lõi hơn 200.000 ha đá vôi cổ của Phong Nha – Kẻ Bàng; Phong Nha hấp dẫn bởi sông ngầm xanh thẳm, còn Thiên Đường gây choáng ngợp với vòm hang rộng và thạch nhũ kỳ ảo.'],
            ['name' => 'Sông Chày – Hang Tối & suối nước Moọc', 'desc' => 'Mặt nước xanh ngọc dưới tán rừng nguyên sinh, kết hợp các hoạt động chèo kayak, bơi suối và khám phá hang tối bằng đèn pin đội đầu.'],
            ['name' => 'Bãi Đá Nhảy', 'desc' => 'Cách Đồng Hới khoảng 26km về phía Bắc, những khối đá bị sóng biển bào mòn qua thời gian tạo dáng như đàn thú đang lao ra giữa làn sóng trắng.'],
            ['name' => 'Biển Nhật Lệ & bán đảo Bảo Ninh', 'desc' => 'Bãi cát trắng mịn trải dài ngay sát trung tâm, buổi chiều yên ả giữa một bên là cửa sông Nhật Lệ, một bên là biển xanh êm sóng.']
        ],
        'cuisine' => [
            ['name' => 'Cháo canh cá lóc & bánh khoái', 'desc' => 'Sợi bột lọc dai mềm nấu cùng cá lóc đồng, thịt nạc và hành lá rất hợp bữa sáng; bánh khoái đổ chảo nóng giòn rụm kèm rau sống và nước chấm bùi béo.'],
            ['name' => 'Cháo hàu Quán Hàu', 'desc' => 'Đặc sản cửa ngõ Đồng Hới nấu từ hàu sông Nhật Lệ tươi béo ngậy, hạt gạo sánh mịn dậy mùi tiêu cay ấm.'],
            ['name' => 'Bánh lọc trần & bánh lọc lá', 'desc' => 'Lớp bột sắn trong veo bọc con tôm đất rim đỏ au và thịt ba chỉ mặn ngọt, ăn nóng cùng nước mắm ớt cắt lát.'],
            ['name' => 'Canh nấm tràm (theo mùa)', 'desc' => 'Loại nấm chỉ mọc rộ ít ngày sau mưa vào khoảng tháng 4 và tháng 7 – 8 âm lịch, vị đắng thanh độc đáo khi xào tôm hoặc nấu canh với rau khoai.']
        ],
        'guide_months' => 'Tháng 4 – 5 thời tiết nắng nhẹ, chưa quá nóng, rất thuận lợi khám phá động Phong Nha, động Thiên Đường và trekking rừng. Tháng 6 – 8 nắng nhiều, phù hợp tắm biển Nhật Lệ, Bảo Ninh.',
        'guide_festivals' => 'Tuần Văn hóa – Du lịch Đồng Hới dịp 30/4 – 1/5 và lễ hội đua thuyền truyền thống trên sông Kiến Giang ngày 2/9.',
        'tips' => 'Trong hang động nền đá ẩm và khá mát, nên mang giày thể thao bám tốt kèm một áo khoác mỏng.'
    ],
    'thua-thien-hue' => [
        'slug' => 'thua-thien-hue',
        'name' => 'Thừa Thiên Huế',
        'category' => 'Di sản & Văn hóa',
        'region_key' => 'trung',
        'region' => 'Miền Trung',
        'best_time' => 'Tháng 1 – Tháng 4',
        'festival' => 'Festival Huế (Theo chu kỳ / 4 mùa)',
        'weather_note' => 'Tháng 10 – 12 mưa dầm kéo dài, nên chuẩn bị áo mưa gọn và giày chống trượt.',
        'summary' => 'Quần thể di tích Cố đô, sông Hương thơ mộng, đầm phá Tam Giang và ẩm thực cung đình.',
        'image' => 'assets/images/thua-thien-hue.jpg',
        'highlights' => [
            ['name' => 'Đại Nội & Kinh thành Huế', 'desc' => 'Không gian cung điện, lầu son gác tía của triều Nguyễn suốt 143 năm; đi buổi sớm khi nắng nhẹ xuyên qua cổng Ngọ Môn sẽ cảm nhận rõ nét trầm mặc cổ kính.'],
            ['name' => 'Hệ thống lăng tẩm (Khải Định, Minh Mạng, Tự Đức)', 'desc' => 'Mỗi khu lăng là một phong cách riêng biệt — từ vẻ uy nghiêm đối xứng của lăng Minh Mạng, nét thơ mộng hồ sen lăng Tự Đức đến khảm sành sứ cầu kỳ tại lăng Khải Định.'],
            ['name' => 'Chùa Thiên Mụ & sông Hương', 'desc' => 'Tháp Phước Duyên soi bóng xuống dòng sông Hương xanh phẳng; cuối chiều ngồi thuyền nghe ca Huế hoặc đứng từ cầu Tràng Tiền ngắm hoàng hôn buông xuống rất dịu mắt.'],
            ['name' => 'Đầm phá Tam Giang & biển Lăng Cô', 'desc' => 'Vùng đầm phá nước lợ rộng lớn yên bình với những hàng cọc nò sáo vẽ bóng xuống mặt nước lúc bình minh và chiều tà.']
        ],
        'cuisine' => [
            ['name' => 'Bún bò Huế chính gốc', 'desc' => 'Nước dùng ninh từ xương bò thơm mùi sả và mắm ruốc dịu nhẹ, sợi bún mảnh hơn miền Bắc, ăn cùng thịt bò, chả cua và rau sống thái nhỏ.'],
            ['name' => 'Cơm hến & bún hến', 'desc' => 'Món dân dã đậm vị miền Trung: cơm nguội trộn hến xào, tóp mỡ giòn, đậu phộng rang, hoa chuối bào và mắm ruốc cay nồng.'],
            ['name' => 'Thế giới bánh Huế (bèo, nậm, lọc)', 'desc' => 'Mỗi đĩa nhỏ gọn xinh xắn với nhân tôm thịt rim cháy cạnh, mỡ hành và chén nước mắm ớt ngọt thanh ăn mãi không ngán.'],
            ['name' => 'Chè Huế', 'desc' => 'Từ chè hạt sen long nhãn thanh mát đến chè bột lọc heo quay mặn ngọt lạ miệng, mang rõ sự cầu kỳ của ẩm thực cố đô.']
        ],
        'guide_months' => 'Tháng 1 – 4 trời dịu mát, ít mưa, phù hợp tham quan Đại Nội và hệ thống lăng tẩm. Tháng 5 – 8 nắng nóng nhưng biển Lăng Cô, phá Tam Giang trong xanh và hoàng hôn rất đẹp.',
        'guide_festivals' => 'Các hoạt động lễ hội 4 mùa của Festival Huế trải dài cả năm (lễ hội áo dài, lễ hội ẩm thực, tuần lễ festival nghệ thuật quốc tế thường rơi vào tháng 4 – 6).',
        'tips' => 'Tham quan Đại Nội và lăng tẩm đi bộ nhiều, nên ăn mặc lịch sự, đi giày êm và mua vé gộp tuyến để tiết kiệm hơn.'
    ],
    'da-nang-quang-nam' => [
        'slug' => 'da-nang-quang-nam',
        'name' => 'Đà Nẵng & Quảng Nam',
        'category' => 'Di sản & Biển',
        'region_key' => 'trung',
        'region' => 'Miền Trung',
        'best_time' => 'Tháng 2 – Tháng 5',
        'festival' => 'Đêm phố cổ Hội An (14 âm lịch) & Pháo hoa Đà Nẵng (Tháng 6 – 7)',
        'weather_note' => 'Tháng 10 – 11 là mùa mưa bão miền Trung, hạn chế đi biển và cù lao.',
        'summary' => 'Bán đảo Sơn Trà, phố cổ Hội An rêu phong và thánh địa Mỹ Sơn bên dòng Thu Bồn.',
        'image' => 'assets/images/da-nang-quang-nam.jpg',
        'highlights' => [
            ['name' => 'Phố cổ Hội An & Chùa Cầu', 'desc' => 'Đô thị thương cảng xưa với những bức tường vàng ươm, giàn hoa giấy và mái ngói rêu phong; về đêm sông Hoài lấp lánh ánh đèn lồng và hoa đăng trôi nhẹ.'],
            ['name' => 'Bán đảo Sơn Trà & biển Mỹ Khê', 'desc' => 'Cung đường ôm sát núi rừng và mặt biển trong vắt; từ chùa Linh Ứng có thể nhìn trọn đường bờ biển dài cong vút của Đà Nẵng.'],
            ['name' => 'Thánh địa Mỹ Sơn', 'desc' => 'Quần thể tháp gạch Chăm cổ nằm gọn giữa thung lũng núi xanh, mang vẻ huyền bí đặc biệt vào buổi sáng khi nắng sớm chiếu xiên qua các vòm cửa cổ.'],
            ['name' => 'Cù Lao Chàm & Ngũ Hành Sơn', 'desc' => 'Cụm đảo gần bờ với làn nước trong thấy đáy để lặn ngắm san hô, còn Ngũ Hành Sơn nổi bật với các hang động đá vôi và chùa cổ ngay giữa thành phố.']
        ],
        'cuisine' => [
            ['name' => 'Cao lầu Hội An', 'desc' => 'Sợi mì vàng dai sần sật riêng có của phố cổ, trộn ít nước sốt đậm vị cùng thịt xá xíu, tóp mỡ giòn và rau sống Trà Quế.'],
            ['name' => 'Mì Quảng', 'desc' => 'Bát mì xăm xắp nước dùng nghệ vàng thơm từ xương, gà hoặc tôm thịt, ăn kèm bánh tráng nướng bẻ vụn, đậu phộng rang và chanh ớt xanh.'],
            ['name' => 'Cơm gà Hội An & bánh đập hến xào', 'desc' => 'Hạt cơm nấu nước luộc gà vàng óng trộn gà xé phay và hành tây chua ngọt; chiều đến thử bánh tráng nướng kẹp bánh ướt giòn dẻo xúc hến xào đậm gia vị.'],
            ['name' => 'Bánh xèo nem lụi & chợ đêm Đà Nẵng', 'desc' => 'Vỏ bánh xèo vàng giòn gói với rau sống và xoài xanh, chấm nước lèo gan đậu phộng béo ngậy đặc trưng miền Trung.']
        ],
        'guide_months' => 'Tháng 2 – 5 nắng đẹp, biển êm, lý tưởng kết hợp tắm biển Mỹ Khê, đi Cù Lao Chàm và dạo Hội An. Tháng 6 – 8 nắng gắt nhưng sôi động với các sự kiện mùa hè.',
        'guide_festivals' => 'Đêm rằm phố cổ Hội An vào tối 14 âm lịch hằng tháng (thắp đèn lồng, thả hoa đăng trên sông Hoài) và Lễ hội pháo hoa quốc tế Đà Nẵng (DIFF) thường tổ chức tháng 6 – 7.',
        'tips' => 'Đà Nẵng và Hội An cách nhau khoảng 30km; đi Hội An đẹp nhất từ sau 16h30 đến tối khi đèn lồng lên sáng.'
    ],
    'phu-yen-binh-dinh' => [
        'slug' => 'phu-yen-binh-dinh',
        'name' => 'Phú Yên & Bình Định',
        'category' => 'Biển đảo & Kỳ quan đá',
        'region_key' => 'trung',
        'region' => 'Miền Trung',
        'best_time' => 'Tháng 3 – Tháng 8',
        'festival' => 'Lễ hội Cầu ngư vùng biển (Đầu năm âm lịch)',
        'weather_note' => 'Tháng 9 – 12 biển động, sóng lớn, không thuận tiện đi cano ra đảo.',
        'summary' => 'Ghềnh Đá Đĩa độc bản, bãi Xép xanh mướt cùng eo biển Kỳ Co – Eo Gió hoang sơ.',
        'image' => 'assets/images/phu-yen-binh-dinh.jpg',
        'highlights' => [
            ['name' => 'Ghềnh Đá Đĩa (Phú Yên)', 'desc' => 'Hàng nghìn cột đá bazan hình lăng trụ đen bóng xếp khít nhau vươn ra sát mép biển, tạo nên cảnh quan hiếm gặp khi sóng trắng vỗ tung bọt.'],
            ['name' => 'Kỳ Co – Eo Gió (Quy Nhơn)', 'desc' => 'Bãi Kỳ Co mang hai sắc nước xanh lam – ngọc bích cạnh vách đá dựng, còn Eo Gió nổi bật với con đường đi bộ men theo triền núi lộng gió hướng ra biển mở.'],
            ['name' => 'Bãi Xép & Mũi Điện', 'desc' => 'Bãi cỏ xanh trải trên vách đá cao nhìn xuống bãi biển hoang sơ; Mũi Điện (hải đăng Đại Lãnh) là một trong những nơi đón ánh bình minh sớm trên đất liền.'],
            ['name' => 'Đầm Ô Loan & Cù Lao Xanh', 'desc' => 'Đầm nước lợ yên bình soi bóng hoàng hôn đỏ rực; Cù Lao Xanh còn giữ được nét mộc mạc, rất hợp để lặn ngắm san hô và nghỉ qua đêm.']
        ],
        'cuisine' => [
            ['name' => 'Sò huyết đầm Ô Loan', 'desc' => 'Sò đánh bắt tại đầm dày thịt và ngọt đậm, ngon nhất khi nướng mọi vừa chín tới hoặc xào me chua cay bên bờ đầm lộng gió.'],
            ['name' => 'Bánh xèo tôm nhảy & chả ram tôm đất', 'desc' => 'Bánh xèo giòn rụm đổ với tôm đất tươi nguyên con đỏ au; chả ram cuốn nhỏ chiên giòn tan chấm nước mắm tỏi ớt ngọt dịu.'],
            ['name' => 'Bánh hỏi lòng heo & mắt cá ngừ đại dương', 'desc' => 'Món sáng quen thuộc ở Phú Yên và Quy Nhơn với đĩa bánh hỏi phết hẹ đi kèm lòng luộc và cháo loãng; buổi tối thử mắt cá ngừ tiềm thuốc bắc nóng hổi.'],
            ['name' => 'Bún chả cá Quy Nhơn & bánh ít lá gai', 'desc' => 'Nước lèo thanh ngọt ninh từ xương cá biển ăn cùng chả cá thu dai thơm; bánh ít lá gai dẻo đen nhân đậu xanh dừa bùi ngọt rất hợp mua làm quà.']
        ],
        'guide_months' => 'Tháng 3 – 8 mùa khô, trời xanh, nước biển trong vắt — thời điểm tốt nhất để đi Kỳ Co, Hòn Khô, Cù Lao Xanh và chụp ảnh dọc cung đường ven biển Phú Yên.',
        'guide_festivals' => 'Lễ hội Cầu ngư tại các làng chài ven biển (tháng 1 – 3 âm lịch) và Lễ hội Đống Đa – Tây Sơn (mùng 5 Tết âm lịch tại Bình Định).',
        'tips' => 'Hai tỉnh nằm sát nhau, rất dễ ghép chung tuyến Quy Nhơn – Phú Yên 4 ngày; các điểm ven biển ít bóng râm nên nhớ mang kem chống nắng và nước uống.'
    ],
    'ninh-thuan' => [
        'slug' => 'ninh-thuan',
        'name' => 'Ninh Thuận',
        'category' => 'Biển & Tiểu sa mạc',
        'region_key' => 'trung',
        'region' => 'Miền Trung',
        'best_time' => 'Tháng 4 – Tháng 8',
        'festival' => 'Lễ hội Katê của người Chăm (Tháng 7 lịch Chăm / Tháng 9 – 10 dương lịch)',
        'weather_note' => 'Nắng gió đặc trưng quanh năm, nên mang mũ rộng vành, kính râm và nước uống.',
        'summary' => 'Vịnh Vĩnh Hy xanh ngắt, Hang Rái, đồi cát Nam Cương và văn hóa Chăm lâu đời.',
        'image' => 'assets/images/ninh-thuan.jpg',
        'highlights' => [
            ['name' => 'Vịnh Vĩnh Hy & cung đường DT702', 'desc' => 'Một bên là núi đá khô cằn nắng gió, một bên là vịnh biển xanh ngọc yên ả — đoạn đường ven biển DT702 luôn nằm trong top cung đường ngắm cảnh đẹp nhất miền Trung.'],
            ['name' => 'Hang Rái', 'desc' => 'Thềm san hô hóa thạch rộng phẳng nằm sát mép nước; lúc bình minh sóng tràn qua tạo thành những dòng thác nước mỏng lấp lánh trên mặt đá.'],
            ['name' => 'Đồi cát Nam Cương', 'desc' => 'Những triền cát thay đổi đường vân mỗi ngày theo gió biển, đẹp dịu dàng nhất vào cuối chiều khi nắng ngả vàng và bóng người Chăm đi qua chân đồi.'],
            ['name' => 'Tháp Pô Klong Garai & vườn nho Phan Rang', 'desc' => 'Cụm tháp gạch đỏ Chăm Pa cổ kính sừng sững trên đồi Trầu; cách đó không xa là những giàn nho xanh rợp bóng cho khách tự tay hái trái.']
        ],
        'cuisine' => [
            ['name' => 'Bánh căn Ninh Thuận', 'desc' => 'Đổ nóng trong khuôn đất nung với nhân tôm, mực tươi hoặc trứng cút, đặc biệt ăn kèm hỗn hợp nước mắm nêm, mỡ hành, xoài bằm và cá kho rất đưa miệng.'],
            ['name' => 'Gỏi cá mai & bún sứa Phan Rang', 'desc' => 'Cá mai rút xương trộn thính, rau thơm, hành tây chấm nước sốt đậu phộng chua ngọt; bún sứa nước dùng trong vắt giòn sần sật, giải nhiệt rất tốt sau buổi đi biển.'],
            ['name' => 'Thịt cừu nướng & cơm gà Phan Rang', 'desc' => 'Cừu thả đồi thịt săn ít mỡ, ướp gia vị nướng than hồng; cơm gà nấu béo thơm ăn kèm muối ớt chanh xanh và gỏi bắp cải.'],
            ['name' => 'Nho tươi & mật nho', 'desc' => 'Vị ngọt thanh xen chút chua nhẹ đặc trưng vùng đất nắng gió, uống đá lạnh giữa buổi trưa Phan Rang cực kỳ sảng khoái.']
        ],
        'guide_months' => 'Tháng 4 – 8 nắng đẹp, biển Vĩnh Hy và Ninh Chữ êm dịu, đồng thời là mùa nho chín tại các vườn ở Phan Rang. Tháng 9 – 11 đôi lúc có mưa nhưng đồi cát và đồng cừu bớt gay gắt.',
        'guide_festivals' => 'Lễ hội Katê diễn ra vào đầu tháng 7 lịch Chăm (thường rơi vào tháng 9 hoặc tháng 10 dương lịch) tại tháp Pô Klong Garai.',
        'tips' => 'Nên ghé Hang Rái vào bình minh và đồi cát Nam Cương vào cuối chiều (sau 16h) để có ánh sáng dịu và tránh nắng gắt.'
    ],
    'lam-dong' => [
        'slug' => 'lam-dong',
        'name' => 'Lâm Đồng',
        'category' => 'Cao nguyên',
        'region_key' => 'trung',
        'region' => 'Miền Trung',
        'best_time' => 'Tháng 10 – Tháng 12',
        'festival' => 'Festival Hoa Đà Lạt (Thường tổ chức cuối năm)',
        'weather_note' => 'Nhiệt độ ngày và đêm chênh lệch rõ, buổi tối có thể xuống dưới 15°C.',
        'summary' => 'Cao nguyên Đà Lạt sương mù với rừng thông, hồ nước tĩnh lặng và mùa hoa dã quỳ.',
        'image' => 'assets/images/lam-dong.jpg',
        'highlights' => [
            ['name' => 'Hồ Tuyền Lâm & Thiền viện Trúc Lâm', 'desc' => 'Mặt hồ rộng được ôm trọn bởi rừng thông xanh mát và sương sớm; ngồi từ triền núi Phụng Hoàng nhìn xuống không gian tách hẳn sự ồn ã của phố thị.'],
            ['name' => 'Đồi Đa Phú, Thiên Phúc Đức & Cầu Đất', 'desc' => 'Những tọa độ săn mây quen thuộc từ tháng 8 đến tháng 12 trước 6h30 sáng, khi lớp mây trắng trôi lững lờ ôm lấy thung lũng thông và đồi chè xanh ngát.'],
            ['name' => 'Đỉnh Langbiang & hồ Suối Vàng', 'desc' => 'Nơi có tầm nhìn rộng bao trọn toàn cảnh cao nguyên; dưới chân là bãi cỏ rộng ven hồ Suối Vàng rất thích hợp dã ngoại, cắm trại cuối tuần.'],
            ['name' => 'Thác Datanla & thác Pongour / Đamb\'ri', 'desc' => 'Datanla gần trung tâm với tuyến máng trượt xuyên rừng thông, còn Pongour ở Đức Trọng gây ấn tượng bởi dòng nước trải rộng qua 7 tầng đá tự nhiên và Đamb\'ri (Bảo Lộc) đổ cao khoảng 90m.']
        ],
        'cuisine' => [
            ['name' => 'Lẩu gà lá é', 'desc' => 'Nồi lẩu nóng hổi nghi ngút khói với vị cay dịu của ớt xiêm xanh, mùi thơm thanh của lá é và thịt gà ta săn ngọt — món ăn chuẩn bài cho buổi tối lạnh.'],
            ['name' => 'Bánh căn Đà Lạt', 'desc' => 'Bánh nhỏ đổ giòn phần đế kèm trứng gà hoặc trứng cút, chấm bát nước mắm pha hành mỡ thả thêm viên xíu mại nóng béo ngậy.'],
            ['name' => 'Bánh ướt lòng gà', 'desc' => 'Sự kết hợp riêng có giữa lớp bánh ướt mỏng mềm nóng hổi với thịt gà xé phay, lòng mề, rau răm và nước mắm chua ngọt cay nhẹ.'],
            ['name' => 'Sữa đậu nành nóng & bánh tráng nướng', 'desc' => 'Nét thú vị rất Đà Lạt khi ngồi góc phố lạnh buổi tối, một tay cầm ly sữa đậu nành pha đậu phộng nóng hổi, một tay ăn bánh tráng nướng than giòn thơm.']
        ],
        'guide_months' => 'Tháng 10 – 12 trời se lạnh, ít mưa, mùa hoa dã quỳ và cỏ hồng. Tháng 1 – 3 là mùa hoa mai anh đào nở hồng quanh trung tâm và vùng ngoại ô. Tháng 5 – 9 có mưa rào chiều.',
        'guide_festivals' => 'Festival Hoa Đà Lạt thường tổ chức vào tháng 12 (theo chu kỳ tổ chức của tỉnh) với không gian hoa quanh hồ Xuân Hương và các làng hoa.',
        'tips' => 'Nên mang áo khoác ấm nhẹ kể cả mùa hè; sáng sớm săn mây ở Cầu Đất hoặc Đa Phú nên xuất phát từ khoảng 4h30 – 5h.'
    ],

    // === MIỀN NAM (5) ===
    'tphcm-dong-nam-bo' => [
        'slug' => 'tphcm-dong-nam-bo',
        'name' => 'Thành phố Hồ Chí Minh & Đông Nam Bộ',
        'category' => 'Đô thị & Sinh thái',
        'region_key' => 'nam',
        'region' => 'Miền Nam',
        'best_time' => 'Tháng 12 – Tháng 4',
        'festival' => 'Đường hoa Nguyễn Huệ (Dịp Tết Nguyên đán)',
        'weather_note' => 'Mùa mưa (tháng 5 – 11) thường có mưa rào lớn bất chợt vào buổi chiều.',
        'summary' => 'Nhịp sống sôi động giữa công trình kiến trúc cũ – mới cùng không gian xanh núi Bà Đen, Cát Tiên.',
        'image' => 'assets/images/tphcm-dong-nam-bo.jpg',
        'highlights' => [
            ['name' => 'Bưu điện Trung tâm & Dinh Độc Lập', 'desc' => 'Những công trình lưu dấu kiến trúc và lịch sử ngay khu trung tâm, kết nối liền mạch với đường sách và phố đi bộ Nguyễn Huệ sôi động về tối.'],
            ['name' => 'Bến Bạch Đằng & buýt sông Sài Gòn', 'desc' => 'Ngồi tàu ngắm hoàng hôn buông xuống phản chiếu trên những tòa nhà kính dọc bờ sông là trải nghiệm nhẹ nhàng để thấy nhịp sống giao thoa của thành phố.'],
            ['name' => 'Núi Bà Đen & làng nổi Tân Lập (Tây Ninh)', 'desc' => 'Nóc nhà Nam Bộ nổi bật với cáp treo lên đỉnh săn mây; còn làng nổi Tân Lập có con đường xuyên rừng tràm dài khoảng 5km rợp bóng xanh mát.'],
            ['name' => 'Vườn quốc gia Cát Tiên', 'desc' => 'Không gian rừng nhiệt đới rộng lớn yên bình cho ai muốn rời khỏi phố thị đi xe đạp xuyên rừng, xem cây cổ thụ và ngắm chim thú buổi sớm.']
        ],
        'cuisine' => [
            ['name' => 'Cơm tấm Sài Gòn', 'desc' => 'Đĩa cơm hạt tơi với miếng sườn nướng than vàng bóng, bì thính, chả trứng, đồ chua và nước mắm kẹo ngọt nhẹ — ăn ngon từ sáng sớm đến khuya.'],
            ['name' => 'Bánh mì & cà phê sữa đá', 'desc' => 'Ổ bánh mì vỏ giòn rụm nhét đầy pa-tê, thịt nguội, bơ béo và dưa chua, đi kèm ly cà phê vợt hoặc cà phê sữa đá đậm đặc buổi sáng.'],
            ['name' => 'Hủ tiếu Nam Vang & ẩm thực đường phố', 'desc' => 'Tô hủ tiếu khô hoặc nước đầy đặn tôm, thịt bằm, gan, trứng cút; buổi tối có thể dạo các khu chợ đêm thưởng thức đủ món giao thoa Bắc – Trung – Nam.'],
            ['name' => 'Bánh tráng phơi sương Tây Ninh', 'desc' => 'Lớp bánh tráng dẻo mềm cuộn thịt luộc, rau rừng vị chát nhẹ và chấm mắm nêm chua cay rất cuốn.']
        ],
        'guide_months' => 'Tháng 12 – 4 là mùa khô, trời nắng ráo, dễ đi bộ tham quan trung tâm TP.HCM, kết hợp đi Tây Ninh (núi Bà Đen, làng nổi Tân Lập) hoặc rừng quốc gia Cát Tiên.',
        'guide_festivals' => 'Đường hoa Nguyễn Huệ dịp Tết âm lịch; Lễ hội sông nước TP.HCM (thường vào mùa hè) và Hội xuân núi Bà Đen (tháng Giêng âm lịch).',
        'tips' => 'Khu trung tâm TP.HCM có thể đi bộ hoặc metro/xe công nghệ; tránh di chuyển giờ cao điểm (7h30 – 8h30 và 17h – 19h).'
    ],
    'an-giang-tu-giac-long-xuyen' => [
        'slug' => 'an-giang-tu-giac-long-xuyen',
        'name' => 'An Giang & Vùng Tứ giác Long Xuyên',
        'category' => 'Sông nước & Núi thốt nốt',
        'region_key' => 'nam',
        'region' => 'Miền Nam',
        'best_time' => 'Tháng 9 – Tháng 11',
        'festival' => 'Lễ hội Vía Bà Chúa Xứ núi Sam (Tháng 4 âm lịch)',
        'weather_note' => 'Mùa nước nổi nhiều kênh rạch đẹp nhất nhưng cần kiểm tra thời tiết trước khi đi xuồng.',
        'summary' => 'Rừng tràm Trà Sư mùa nước nổi, hàng thốt nốt Bảy Núi và nét văn hóa Khmer đặc sắc.',
        'image' => 'assets/images/an-giang.jpg',
        'highlights' => [
            ['name' => 'Rừng tràm Trà Sư', 'desc' => 'Vào mùa nước nổi, mặt nước dưới tán tràm phủ kín tấm thảm bèo xanh mướt; ngồi xuồng chèo len lỏi giữa không gian rợp bóng chim cò cực kỳ dịu mắt.'],
            ['name' => 'Hồ Tà Pạ & vùng Bảy Núi (Tri Tôn)', 'desc' => 'Hồ nước xanh ngắt nằm giữa vách đá núi cô độc, bao quanh là cánh đồng lúa bát ngát điểm xuyết những hàng thốt nốt vươn cao đặc trưng miền biên viễn.'],
            ['name' => 'Miếu Bà Chúa Xứ núi Sam & Tây An Cổ Tự', 'desc' => 'Không gian kiến trúc giao thoa văn hóa độc đáo ở Châu Đốc, sầm uất nhất vào mùa lễ hội tháng 4 âm lịch.'],
            ['name' => 'Xóm Chăm & chợ biên giới', 'desc' => 'Nơi lưu giữ nếp nhà sàn gỗ, thánh đường mái vòm trắng và nghề dệt thổ cẩm truyền thống rất khác biệt giữa miền Tây sông nước.']
        ],
        'cuisine' => [
            ['name' => 'Gà đốt Ô Thum chấm muối ớt lá chúc', 'desc' => 'Gà ta Tri Tôn ướp sả, tỏi và lá chúc rồi đốt lửa cho da vàng giòn thơm lừng mùi tinh dầu lá chúc, xé ăn nóng rất đậm vị.'],
            ['name' => 'Lẩu mắm & cá linh bông điên điển', 'desc' => 'Món ngon đúng điệu mùa nước nổi với vị mắm cá linh đậm đà, thả thêm cá linh non béo mềm và bông điên điển vàng rực giòn ngọt.'],
            ['name' => 'Tung lò mò (lạp xưởng bò người Chăm)', 'desc' => 'Làm từ thịt bò trộn cơm nguội và gia vị rồi phơi nắng, nướng lên than hồng thơm nức, vị chua nhẹ lạ miệng.'],
            ['name' => 'Bún cá Long Xuyên & bò bảy món núi Sam', 'desc' => 'Tô bún cá nấu nước nghệ vàng thơm dịu ăn kèm bông điên điển; chiều tối quanh chân núi Sam có các quán bò bảy món trứ danh.']
        ],
        'guide_months' => 'Tháng 9 – 11 là mùa nước nổi, bèo xanh phủ kín rừng tràm Trà Sư, cá linh và bông điên điển vào mùa. Tháng 1 – 4 thời tiết khô ráo, thuận tiện tham quan núi Cấm và vùng Tứ giác Long Xuyên.',
        'guide_festivals' => 'Lễ hội Vía Bà Chúa Xứ núi Sam (23 – 27/4 âm lịch) và lễ hội đua bò Bảy Núi vào dịp lễ Sene Dolta của đồng bào Khmer (cuối tháng 8 âm lịch).',
        'tips' => 'Đường vào các điểm ở Tri Tôn khá vắng vào buổi trưa, nên chủ động mang theo nước uống, mũ nón và sạc dự phòng.'
    ],
    'can-tho-dong-thap' => [
        'slug' => 'can-tho-dong-thap',
        'name' => 'Cần Thơ & Đồng Tháp',
        'category' => 'Sông nước',
        'region_key' => 'nam',
        'region' => 'Miền Nam',
        'best_time' => 'Tháng 12 – Tháng 4',
        'festival' => 'Ngày hội Du lịch Văn hóa Chợ nổi Cái Răng (Tháng 7)',
        'weather_note' => 'Nên đi chợ nổi từ 5h – 7h sáng để tránh nắng và bắt đúng lúc ghe tàu đông nhất.',
        'summary' => 'Chợ nổi Cái Răng buổi sớm, đồng sen Tháp Mười và rừng tràm mùa nước nổi.',
        'image' => 'assets/images/can-tho-dong-thap.jpg',
        'highlights' => [
            ['name' => 'Chợ nổi Cái Răng', 'desc' => 'Chợ đầu mối nông sản trên sông nhộn nhịp nhất từ 5h – 7h sáng, nổi bật với những cây "bẹo" treo đủ loại trái cây trên mũi ghe để người mua nhận ra từ xa.'],
            ['name' => 'Vườn quốc gia Tràm Chim (Đồng Tháp)', 'desc' => 'Khu đất ngập nước Ramsar rộng lớn với kênh rạch xanh mát, mùa nước nổi có thể ngồi xuồng ngắm hàng trăm loài chim trời và đồng sen hồng ngát hương.'],
            ['name' => 'Làng hoa Sa Đéc', 'desc' => 'Làng nghề hơn 100 năm tuổi với những luống hoa trồng trên giàn cao vượt mặt nước, rực rỡ nhất vào những tuần giáp Tết Nguyên đán.'],
            ['name' => 'Nhà cổ Bình Thủy & vườn trái cây Phong Điền', 'desc' => 'Ngôi nhà cổ họ Dương xây từ năm 1870 pha nét Á – Âu; gần đó là các miệt vườn rợp bóng chôm chôm, dâu hạ châu cho khách tự tay hái trái.']
        ],
        'cuisine' => [
            ['name' => 'Cá lóc nướng trui cuộn lá sen non', 'desc' => 'Cá lóc đồng nướng rơm chín thơm lớp da cháy xém, gỡ thịt ngọt cuộn cùng lá sen non hơi chát, bún tươi và rau sống chấm mắm me chua ngọt.'],
            ['name' => 'Hủ tiếu Sa Đéc', 'desc' => 'Sợi hủ tiếu bột gạo mềm dai không bở, nước lèo xương trong ngọt tự nhiên, đặc biệt ăn ngon ngay tại các lò hủ tiếu truyền thống.'],
            ['name' => 'Cơm huyết rồng gói lá sen & ốc bươu hấp tiêu', 'desc' => 'Món mộc mạc giữa đồng sen Tháp Mười: hạt gạo huyết rồng bùi thơm thấm mùi lá sen thoang thoảng, dùng cùng ốc bươu giòn cay nồng vị tiêu xanh.'],
            ['name' => 'Bánh xèo miền Tây & ăn sáng trên ghe', 'desc' => 'Ngồi ghe bồng bềnh ăn tô hủ tiếu nóng hoặc ly cà phê đá buổi sớm giữa chợ nổi là trải nghiệm rất đặc trưng; trưa về thưởng thức bánh xèo và trái cây tại vườn.']
        ],
        'guide_months' => 'Tháng 12 – 4 mùa khô mát, thuận tiện đi ghe chợ nổi và làng hoa Sa Đéc (đẹp nhất sát Tết âm lịch). Tháng 5 – 8 mùa trái cây miệt vườn. Tháng 9 – 11 mùa nước nổi ở Tràm Chim.',
        'guide_festivals' => 'Ngày hội Du lịch Chợ nổi Cái Răng (thường vào tháng 7); Festival hoa kiểng Sa Đéc và không khí nhộn nhịp tại làng hoa dịp giáp Tết Nguyên đán.',
        'tips' => 'Xuất phát từ bến Ninh Kiều ra chợ nổi khoảng 5h sáng để tránh nắng gắt và kịp nhìn cảnh mua bán đông đúc nhất.'
    ],
    'kien-giang-tay-nam' => [
        'slug' => 'kien-giang-tay-nam',
        'name' => 'Kiên Giang & Biển đảo Tây Nam',
        'category' => 'Biển đảo',
        'region_key' => 'nam',
        'region' => 'Miền Nam',
        'best_time' => 'Tháng 11 – Tháng 4',
        'festival' => 'Lễ hội Nguyễn Trung Trực (Tháng 8 âm lịch)',
        'weather_note' => 'Tháng 6 – 9 mùa mưa gió Tây Nam, sóng lớn, tàu ra đảo có thể bị hoãn.',
        'summary' => 'Đảo ngọc Phú Quốc, quần đảo Nam Du và những buổi hoàng hôn êm ả phía Tây.',
        'image' => 'assets/images/kien-giang.jpg',
        'highlights' => [
            ['name' => 'Bãi Sao & cụm đảo An Thới (Phú Quốc)', 'desc' => 'Cát trắng mịn trải dài cùng làn nước êm trong suốt mùa khô; đi cano ra Hòn Móng Tay, Hòn Thơm rất tiện để tắm biển và lặn ngắm san hô.'],
            ['name' => 'Mũi Dinh Cậu & bờ Tây đón hoàng hôn', 'desc' => 'Phú Quốc là một trong số ít nơi ở Việt Nam nhìn thấy mặt trời lặn trọn xuống mặt biển, buổi chiều cả dải bờ biển nhuộm sắc cam tím rực rỡ.'],
            ['name' => 'Quần đảo Nam Du & Hòn Sơn', 'desc' => 'Hai điểm đảo yên bình hơn Phú Quốc với những rặng dừa nghiêng sát mép nước, đường ven đảo xanh mát và không khí làng chài mộc mạc.'],
            ['name' => 'Thắng cảnh Hà Tiên', 'desc' => 'Vùng đất ven vịnh Thái Lan nổi tiếng với biển Mũi Nai, Thạch Động, đầm Đông Hồ và chùa Xà Xía đậm nét văn hóa Khmer.']
        ],
        'cuisine' => [
            ['name' => 'Bún quậy Phú Quốc', 'desc' => 'Sợi bún tươi ép tại chỗ kết hợp chả cá và chả tôm xay quết trực tiếp vào tô rồi chan nước sôi chín tới, tự pha nước chấm muối ớt tắc chanh ngay tại quầy.'],
            ['name' => 'Gỏi cá trích', 'desc' => 'Cá trích tươi lạng mỏng trộn hành tây, dừa nạo và rau thơm, cuốn bánh tráng chấm nước mắm Phú Quốc pha đậu phộng giã giập béo bùi.'],
            ['name' => 'Hải sản làng chài Hàm Ninh & chợ đêm', 'desc' => 'Ghẹ hấp, nhum nướng mỡ hành và mực tươi câu đêm ngọt thịt tự nhiên, chỉ cần chấm muối tiêu chanh là trọn vị biển.'],
            ['name' => 'Bún cá Kiên Giang', 'desc' => 'Đặc trưng vùng Rạch Giá với cá lóc đồng tách xương, tôm tươi và nước lèo nấu thanh nhẹ ăn kèm rau đắng, giá đỗ.']
        ],
        'guide_months' => 'Tháng 11 – 4 biển êm, nắng ấm, nước trong vắt — lý tưởng lặn ngắm san hô ở Phú Quốc, Nam Du, Hòn Sơn và khám phá Hà Tiên.',
        'guide_festivals' => 'Lễ hội truyền thống Anh hùng dân tộc Nguyễn Trung Trực tại Rạch Giá (26 – 28/8 âm lịch hằng năm).',
        'tips' => 'Nếu đi Nam Du hoặc Hòn Sơn bằng tàu cao tốc từ Rạch Giá, nên theo dõi dự báo sóng trước 1 – 2 ngày và đặt vé khứ hồi sớm dịp lễ.'
    ],
    'ca-mau' => [
        'slug' => 'ca-mau',
        'name' => 'Cà Mau',
        'category' => 'Rừng ngập mặn & Cực Nam',
        'region_key' => 'nam',
        'region' => 'Miền Nam',
        'best_time' => 'Tháng 12 – Tháng 4',
        'festival' => 'Lễ hội Nghinh Ông Sông Đốc (Tháng 2 âm lịch)',
        'weather_note' => 'Mùa mưa đường vào một số tuyến sinh thái ẩm ướt, nên mang giày dễ đi và thuốc chống muỗi.',
        'summary' => 'Mũi Cà Mau địa đầu cực Nam, rừng ngập mặn nguyên sinh và rừng U Minh Hạ.',
        'image' => 'assets/images/ca-mau.jpg',
        'highlights' => [
            ['name' => 'Mũi Cà Mau & cột mốc tọa độ 001', 'desc' => 'Vùng đất địa đầu cực Nam Tổ quốc với biểu tượng mũi tàu hướng ra biển lớn; chiều xuống có thể ngắm ráng chiều buông trên cả mặt biển bao la.'],
            ['name' => 'Rừng ngập mặn nguyên sinh', 'desc' => 'Một trong những hệ sinh thái rừng ngập mặn rộng lớn trên thế giới với những rễ đước chằng chịt đâm sâu xuống bãi bồi, là nơi sinh trưởng tự nhiên của tôm cua trù phú.'],
            ['name' => 'Vườn quốc gia U Minh Hạ', 'desc' => 'Không gian rừng tràm trên đất than bùn hoang sơ, nơi bạn có thể đi xuồng len lỏi qua kênh rạch và tìm hiểu nghề gác kèo ong lấy mật hoa tràm.'],
            ['name' => 'Cánh đồng điện gió & chùa Xiêm Cán', 'desc' => 'Các trụ quạt gió trắng vươn cao trên mặt biển gần bờ rất hợp ngắm bình minh; chùa Xiêm Cán nổi bật với mái chạm trổ tinh xảo mang dấu ấn Khmer.']
        ],
        'cuisine' => [
            ['name' => 'Cua Cà Mau', 'desc' => 'Cua sống tự nhiên trong vùng ngập mặn nên thịt chắc và gạch béo đậm, ngon nhất là cua luộc bia hoặc rang me giữ trọn độ ngọt thanh.'],
            ['name' => 'Mật hoa tràm & ong non chiên giòn', 'desc' => 'Gắn liền với nghề gác kèo ong rừng U Minh Hạ: mật hoa tràm thơm dịu tự nhiên, còn nhộng ong non chiên giòn béo bùi cuộn rau rừng ăn cực lạ miệng.'],
            ['name' => 'Lẩu mắm U Minh', 'desc' => 'Nồi lẩu đậm đà nấu từ mắm đồng, ăn kèm cá lóc, lươn và hơn chục loại rau rừng chỉ vùng U Minh mới sẵn như đọt choại, bông súng, rau dừa.'],
            ['name' => 'Tôm khô Rạch Gốc & ba khía muối', 'desc' => 'Tôm đất luộc phơi tự nhiên màu đỏ đẹp, dai ngọt; ba khía trộn tỏi ớt chanh đường ăn cùng cơm nóng rất đưa cơm.']
        ],
        'guide_months' => 'Tháng 12 – 4 mùa khô nắng ráo, thuận tiện di chuyển ra Đất Mũi và đi xuyên rừng U Minh Hạ. Tháng 5 – 11 là mùa mưa, hệ sinh thái xanh rậm nhưng cần xem dự báo thời tiết.',
        'guide_festivals' => 'Lễ hội Nghinh Ông Sông Đốc (14 – 16/2 âm lịch) — lễ hội lớn của ngư dân vùng biển Tây Nam.',
        'tips' => 'Từ TP. Cà Mau ra Đất Mũi mất khoảng 2 – 2,5 giờ đường bộ, có thể đi về trong ngày; nên mang theo thuốc chống muỗi nếu vào sâu trong rừng tràm.'
    ]
];

// 6 địa danh xuất hiện trên slide banner trang chủ (đã có đủ 6 ảnh)
$bannerSlugs = [
    'cao-bang',
    'ha-giang',
    'da-nang-quang-nam',
    'lam-dong',
    'can-tho-dong-thap',
    'kien-giang-tay-nam'
];