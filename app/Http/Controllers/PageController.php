<?php
 
namespace App\Http\Controllers;
 
class PageController extends Controller
{
    // Hiển thị trang giới thiệu: truyền dữ liệu bằng mảng
    public function about()
    {
        return view('about', [
            'monHoc' => 'MH31 - Xây dựng website bằng phần mềm mã nguồn mở',
            'donVi' => 'Khoa Công nghệ thông tin - Trường Cao đẳng nghề Bách khoa Hà Nội',
            'congNghe' => ['PHP 8.2', 'Laravel 12', 'MySQL', 'Bootstrap 5', 'Git/GitHub'],
        ]);
    }
 
    // Hiển thị danh sách giảng viên từ mảng dữ liệu mẫu
    public function danhSachGiangVien()
    {
        $giangViens = [
            [
                'ma_gv' => 'GV001',
                'ho_ten' => 'Đỗ Văn Uy',
                'email' => 'UyDV@hactech.edu.vn',
                'so_dien_thoai' => '0912345601',
                'don_vi' => 'Khoa Công nghệ thông tin',
                'bang_cap' => 'Thạc sĩ',
            ],
            [
                'ma_gv' => 'GV002',
                'ho_ten' => 'Lê Thị Hòa',
                'email' => 'HoaLT@hactech.edu.vn',
                'so_dien_thoai' => '0912345602',
                'don_vi' => 'Tổ Kỹ thuật phần mềm',
                'bang_cap' => 'Thạc sĩ',
            ],
            [
                'ma_gv' => 'GV003',
                'ho_ten' => 'Nguyễn Thị Ngọc Bích',
                'email' => 'BichNT@hactech.edu.vn',
                'so_dien_thoai' => '0912345603',
                'don_vi' => 'Tổ Kỹ thuật phần mềm',
                'bang_cap' => 'Thạc sĩ',
            ],
            [
                'ma_gv' => 'GV004',
                'ho_ten' => 'Mai Tiến Đạt',
                'email' => 'DatMT@hactech.edu.vn',
                'so_dien_thoai' => '0912345604',
                'don_vi' => 'Tổ Kỹ thuật phần cứng máy tính',
                'bang_cap' => 'Tiến sĩ',
            ],
            [
                'ma_gv' => 'GV005',
                'ho_ten' => 'Nguyễn Thị Hải Yến',
                'email' => 'YenNT@hactech.edu.vn',
                'so_dien_thoai' => '0912345605',
                'don_vi' => 'Tổ Kỹ thuật đồ họa máy tính',
                'bang_cap' => 'Tiến sĩ',
            ],
            //  [
            //     'ma_gv' => 'GV006',
            //     'ho_ten' => 'Đỗ Quốc Hiển',
            //     'email' => 'HienDQ@hactech.edu.vn',
            //     'so_dien_thoai' => '0869091228',
            //     'don_vi' => 'Tổ Kỹ thuật đồ họa máy tính',
            //     'bang_cap' => 'Cao Đẳng',
            // ],
        ];
        // $giangViens = []; // Tạm thời gán mảng rỗng để kiểm tra @empty
 
        return view('pages.giang-vien', compact('giangViens'));
    }
}
