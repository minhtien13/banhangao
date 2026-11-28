<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Menu;
use App\Models\product;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Clear existing menus and products to avoid duplication
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Menu::truncate();
        product::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 1. Seed Menus (Categories)
        $categories = [
            [
                'id' => 1,
                'name' => 'Áo Thun',
                'is_active' => 1,
                'limited_edition' => 0,
                'parent_id' => 0,
            ],
            [
                'id' => 2,
                'name' => 'Áo Khoác',
                'is_active' => 1,
                'limited_edition' => 1,
                'parent_id' => 0,
            ],
            [
                'id' => 3,
                'name' => 'Quần Jean',
                'is_active' => 1,
                'limited_edition' => 0,
                'parent_id' => 0,
            ],
            [
                'id' => 4,
                'name' => 'Phụ Kiện',
                'is_active' => 1,
                'limited_edition' => 0,
                'parent_id' => 0,
            ]
        ];

        foreach ($categories as $cat) {
            Menu::create($cat);
        }

        // 2. Seed Products with rich demo content
        $products = [
            // Áo Thun (Menu ID: 1)
            [
                'title' => 'Áo Thun Cotton Basic Trắng',
                'slug_url' => Str::slug('Áo Thun Cotton Basic Trắng'),
                'thumb' => 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?w=800&auto=format&fit=crop',
                'menu_id' => 1,
                'price' => 250000,
                'price_sale' => 180000,
                'is_active' => 1,
                'product_code' => 'AT-WHITE-01',
                'product_color' => 'Trắng',
                'size' => 1, // Let's say M size
                'sale' => 28, // 28% off
                'content' => '<h3>Áo Thun Cotton Basic Trắng - Phong Cách Tối Giản, Trẻ Trung</h3>
<p>Chiếc áo thun basic trắng luôn là món đồ không thể thiếu trong tủ đồ của bất kỳ ai nhờ tính tiện dụng và khả năng phối đồ không giới hạn.</p>
<h4>Đặc điểm nổi bật:</h4>
<ul>
  <li><strong>Chất liệu cao cấp:</strong> Được dệt từ 100% sợi Cotton tự nhiên, giúp áo có bề mặt mềm mịn, độ dày vừa phải, không xù lông và cực kỳ thân thiện với làn da.</li>
  <li><strong>Khả năng co giãn và thấm hút:</strong> Co giãn 4 chiều linh hoạt mang lại cảm giác thoải mái khi vận động. Khả năng thấm hút mồ hôi tối ưu giữ cho bạn luôn khô thoáng suốt ngày dài.</li>
  <li><strong>Phom dáng hiện đại:</strong> Thiết kế phom Regular Fit vừa vặn, tôn dáng người mặc, phù hợp cho cả nam và nữ.</li>
</ul>
<h4>Hướng dẫn bảo quản:</h4>
<ul>
  <li>Giặt máy ở nhiệt độ thường, khuyến khích sử dụng túi giặt để giữ phom dáng tốt nhất.</li>
  <li>Không sử dụng chất tẩy rửa mạnh hoặc đổ trực tiếp nước xả lên bề mặt vải.</li>
  <li>Lộn trái áo khi phơi và tránh phơi dưới ánh nắng mặt trời gay gắt.</li>
</ul>'
            ],
            [
                'title' => 'Áo Thun Premium Đen Cá Tính',
                'slug_url' => Str::slug('Áo Thun Premium Đen Cá Tính'),
                'thumb' => 'https://images.unsplash.com/photo-1583743814966-8936f5b7be1a?w=800&auto=format&fit=crop',
                'menu_id' => 1,
                'price' => 290000,
                'price_sale' => 220000,
                'is_active' => 1,
                'product_code' => 'AT-BLACK-02',
                'product_color' => 'Đen',
                'size' => 2, // L
                'sale' => 24,
                'content' => '<h3>Áo Thun Premium Đen Cá Tính - Chất Liệu Dày Dặn, Đậm Chất Đường Phố</h3>
<p>Một thiết kế dành riêng cho những bạn trẻ yêu thích phong cách tối giản nhưng vẫn mang đậm cá tính riêng biệt.</p>
<h4>Ưu điểm sản phẩm:</h4>
<ul>
  <li><strong>Chất vải Cotton 2 chiều (250GSM):</strong> Giúp áo giữ phom cực tốt, đứng dáng, không lo bị nhão sau nhiều lần giặt.</li>
  <li><strong>Độ bền màu cao:</strong> Công nghệ nhuộm hoạt tính tiên tiến đảm bảo áo không bị phai màu hay loang lổ khi giặt chung với quần áo khác.</li>
  <li><strong>Cổ áo bo thun chắc chắn:</strong> Thiết kế cổ bo dày dặn, không bị giãn hay chảy xệ sau thời gian dài sử dụng.</li>
</ul>
<h4>Cách phối đồ gợi ý:</h4>
<p>Dễ dàng kết hợp với quần short, quần jean rách hoặc phối layer bên trong áo khoác flannel để tạo nên set đồ dạo phố năng động, thời thượng.</p>'
            ],
            [
                'title' => 'Áo Thun Oversize Streetwear',
                'slug_url' => Str::slug('Áo Thun Oversize Streetwear'),
                'thumb' => 'https://images.unsplash.com/photo-1576566588028-4147f3842f27?w=800&auto=format&fit=crop',
                'menu_id' => 1,
                'price' => 320000,
                'price_sale' => 250000,
                'is_active' => 1,
                'product_code' => 'AT-OVER-03',
                'product_color' => 'Xám Khói',
                'size' => 3, // XL
                'sale' => 22,
                'content' => '<h3>Áo Thun Oversize Streetwear - Phóng Khoáng, Năng Động</h3>
<p>Sản phẩm dẫn đầu xu hướng thời trang đường phố với thiết kế phom rộng rãi, thoải mái và đầy cá tính.</p>
<h4>Chi tiết kỹ thuật:</h4>
<ul>
  <li><strong>Thành phần chất liệu:</strong> 95% Cotton nguyên chất kết hợp 5% Spandex giúp gia tăng độ bền chắc và độ đàn hồi tối ưu.</li>
  <li><strong>Màu sắc độc đáo:</strong> Gam màu Xám khói (Wash bụi bặm) được xử lý tỉ mỉ, tạo hiệu ứng thị giác ấn tượng và thời trang.</li>
  <li><strong>Đường may tỉ mỉ:</strong> Đường chỉ đôi chắc chắn ở vai, nách và gấu áo đảm bảo độ bền tối đa khi mặc hàng ngày.</li>
</ul>'
            ],

            // Áo Khoác (Menu ID: 2)
            [
                'title' => 'Áo Khoác Da Biker Cao Cấp',
                'slug_url' => Str::slug('Áo Khoác Da Biker Cao Cấp'),
                'thumb' => 'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=800&auto=format&fit=crop',
                'menu_id' => 2,
                'price' => 1200000,
                'price_sale' => 890000,
                'is_active' => 1,
                'product_code' => 'AK-DA-04',
                'product_color' => 'Đen Bóng',
                'size' => 2,
                'sale' => 25,
                'content' => '<h3>Áo Khoác Da Biker Cao Cấp - Phong Cách Quý Ông Lịch Lãm, Phong Trần</h3>
<p>Biểu tượng của sự nam tính và phóng khoáng. Chiếc áo khoác da Biker mang lại vẻ ngoài cực kỳ lôi cuốn và đẳng cấp cho người mặc.</p>
<h4>Chi tiết sản phẩm:</h4>
<ul>
  <li><strong>Chất liệu da nhân tạo PU nhập khẩu:</strong> Bề mặt giả da mềm mịn như da thật, chống thấm nước nhẹ, không lo bong tróc, nổ da trong điều kiện thời tiết nóng ẩm tại Việt Nam.</li>
  <li><strong>Lót trong êm ái:</strong> Lớp lót dù mềm mại, thoáng mát và có túi ẩn tiện lợi phía trong để đựng điện thoại hoặc ví tiền an toàn.</li>
  <li><strong>Phụ kiện kim loại không gỉ:</strong> Khóa kéo kéo trơn tru, bền bỉ cùng hệ thống cúc bấm thép không gỉ cá tính làm tăng thêm vẻ sang trọng của áo.</li>
</ul>
<h4>Bảo quản đúng cách:</h4>
<p>Nên lau bằng khăn ẩm sạch khi có vết bẩn. Tránh giặt máy trực tiếp, nên giặt khô là hơi định kỳ để giữ form dáng bền lâu.</p>'
            ],
            [
                'title' => 'Áo Khoác Bomber Gió 2 Lớp',
                'slug_url' => Str::slug('Áo Khoác Bomber Gió 2 Lớp'),
                'thumb' => 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?w=800&auto=format&fit=crop',
                'menu_id' => 2,
                'price' => 450000,
                'price_sale' => 350000,
                'is_active' => 1,
                'product_code' => 'AK-BOMBER-05',
                'product_color' => 'Xanh Rêu',
                'size' => 1,
                'sale' => 22,
                'content' => '<h3>Áo Khoác Bomber Gió 2 Lớp - Nhẹ Nhàng, Chống Thấm, Tiện Dụng</h3>
<p>Mẫu áo khoác đa năng thích hợp sử dụng cho cả mùa nắng lẫn mùa mưa nhờ chất liệu chống gió bụi cực tốt.</p>
<h4>Ưu điểm nổi bật:</h4>
<ul>
  <li>Chất liệu dù poly-este 2 lớp cản gió, giữ ấm hiệu quả và hạn chế thấm nước khi gặp mưa phùn nhẹ.</li>
  <li>Bo chun cổ tay, gấu áo và cổ áo dày dặn, ôm khít cơ thể giữ ấm tốt mà vẫn thông thoáng.</li>
  <li>Túi chéo hai bên có khóa kéo tiện lợi cùng một túi khóa kéo trên tay áo tạo điểm nhấn phong cách quân đội cá tính.</li>
</ul>'
            ],

            // Quần Jean (Menu ID: 3)
            [
                'title' => 'Quần Jean Slimfit Xanh Đậm',
                'slug_url' => Str::slug('Quần Jean Slimfit Xanh Đậm'),
                'thumb' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?w=800&auto=format&fit=crop',
                'menu_id' => 3,
                'price' => 550000,
                'price_sale' => 420000,
                'is_active' => 1,
                'product_code' => 'QJ-SLIM-06',
                'product_color' => 'Xanh Indigo',
                'size' => 30, // Jean size
                'sale' => 24,
                'content' => '<h3>Quần Jean Slimfit Xanh Đậm - Thiết Kế Tôn Dáng, Co Giãn Thoải Mái</h3>
<p>Quần jean Slimfit là sự cân bằng tuyệt vời giữa sự thoải mái và phom dáng lịch lãm, hiện đại cho phái mạnh.</p>
<h4>Tính năng nổi bật:</h4>
<ul>
  <li><strong>Vải Denim cao cấp co giãn nhẹ:</strong> Thành phần gồm 98% cotton bền chắc và 2% spandex giúp quần co giãn linh hoạt, không gây cảm giác gò bó khi đứng lên ngồi xuống.</li>
  <li><strong>Màu nhuộm Indigo bền đẹp:</strong> Màu xanh đậm nguyên bản, dễ kết hợp với áo sơ mi, áo thun hay áo khoác các loại.</li>
  <li><strong>Phụ kiện đồng bộ:</strong> Khóa kéo đồng chắc chắn, khuy cài dập nổi logo sắc nét và túi lót vải cotton dày dặn bên trong.</li>
</ul>'
            ],
            [
                'title' => 'Quần Jean Rách Gối Bụi Bặm',
                'slug_url' => Str::slug('Quần Jean Rách Gối Bụi Bặm'),
                'thumb' => 'https://images.unsplash.com/photo-1541099649105-f69ad21f3246?w=800&auto=format&fit=crop',
                'menu_id' => 3,
                'price' => 590000,
                'price_sale' => 480000,
                'is_active' => 1,
                'product_code' => 'QJ-DESTROY-07',
                'product_color' => 'Xanh Nhạt Wash',
                'size' => 31,
                'sale' => 19,
                'content' => '<h3>Quần Jean Rách Gối Bụi Bặm - Đậm Chất Streetwear Cá Tính</h3>
<p>Dành riêng cho những tín đồ yêu thích sự phá cách và cá tính mạnh mẽ trong gu thời trang hàng ngày.</p>
<h4>Đặc điểm chi tiết:</h4>
<ul>
  <li>Kỹ thuật mài rách (distressed) tự nhiên ở hai bên đầu gối cực kỳ phong cách và bắt mắt.</li>
  <li>Phom dáng ôm nhẹ (tapered) từ đùi xuống mắt cá giúp chân trông thon dài và tôn dáng giày sneaker đi kèm.</li>
  <li>Vải denim cotton dầy dặn, bền bỉ thách thức thời gian.</li>
</ul>'
            ],

            // Phụ Kiện (Menu ID: 4)
            [
                'title' => 'Nón Lưỡi Trai Kaki Cổ Điển',
                'slug_url' => Str::slug('Nón Lưỡi Trai Kaki Cổ Điển'),
                'thumb' => 'https://images.unsplash.com/photo-1534215754734-18e55d13ce35?w=800&auto=format&fit=crop',
                'menu_id' => 4,
                'price' => 180000,
                'price_sale' => 120000,
                'is_active' => 1,
                'product_code' => 'PK-NON-08',
                'product_color' => 'Đen Nhám',
                'size' => 0, // Free size
                'sale' => 33,
                'content' => '<h3>Nón Lưỡi Trai Kaki Cổ Điển - Che Nắng Thời Trang, Tiện Lợi</h3>
<p>Một món phụ kiện không thể thiếu cho những chuyến dã ngoại, dạo phố hay hoạt động thể thao ngoài trời.</p>
<h4>Thông tin chi tiết:</h4>
<ul>
  <li>Chất liệu 100% sợi kaki dầy dặn, giữ form nón đứng dáng, thông thoáng và thấm hút tốt nhờ các lỗ thông khí nhỏ quanh nón.</li>
  <li>Khóa kim loại phía sau dễ dàng điều chỉnh kích thước ôm vừa vặn vòng đầu.</li>
  <li>Thiết kế lưỡi trai uốn cong nhẹ giúp chắn nắng tối đa mà không che khuất tầm nhìn.</li>
</ul>'
            ],
            [
                'title' => 'Túi Tote Vải Canvas Đa Năng',
                'slug_url' => Str::slug('Túi Tote Vải Canvas Đa Năng'),
                'thumb' => 'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?w=800&auto=format&fit=crop',
                'menu_id' => 4,
                'price' => 150000,
                'price_sale' => 950000,
                'is_active' => 1,
                'product_code' => 'PK-TOTE-09',
                'product_color' => 'Kem Trắng',
                'size' => 0,
                'sale' => 36,
                'content' => '<h3>Túi Tote Vải Canvas Đa Năng - Thân Thiện Môi Trường, Đựng Cả Thế Giới</h3>
<p>Mẫu túi xách vải bố thời trang được giới trẻ đặc biệt ưa chuộng nhờ sự tiện dụng, nhẹ nhàng và khả năng mang theo nhiều vật dụng cá nhân.</p>
<h4>Đặc điểm nổi bật:</h4>
<ul>
  <li><strong>Chất liệu vải Canvas dầy dặn:</strong> Chịu lực cực tốt, an tâm đựng laptop, sách vở hay đồ trang điểm thoải mái mà không lo rách đường may.</li>
  <li><strong>Kích thước rộng rãi:</strong> Ngăn chứa đồ rộng rãi kèm ngăn nhỏ có khóa kéo tiện lợi bên trong để đựng chìa khóa, thẻ xe, son môi.</li>
  <li><strong>Quai đeo êm ái:</strong> Đường may may gia cố chữ X chắc chắn ở quai túi, tạo cảm giác thoải mái khi đeo vai liên tục trong thời gian dài.</li>
</ul>'
            ]
        ];

        foreach ($products as $prod) {
            product::create($prod);
        }
    }
}