# BÁO CÁO: HỆ THỐNG QUẢN LÝ DỰ ÁN
**(Project Management System)**

## Người đóng góp (Nhóm thực hiện)

| Thành viên                  | MSSV      | Lớp   | Tỷ lệ đóng góp |
| **Nguyễn Huỳnh Hồng Phước** | 725105136 | K72E3 | **60%**        |
| **Phạm Thị Minh Châu**      | 725105026 | K72E1 | **40%**        |

## Hướng dẫn cài đặt

1. **Cài đặt XAMPP:**
   - Tải xuống và cài đặt [XAMPP](https://www.apachefriends.org/index.html).
   - Bật Apache và MySQL từ bảng điều khiển XAMPP.

2. **Import Database:**
   - Mở trình duyệt và truy cập `http://localhost/phpmyadmin`.
   - Tạo một database mới (tên: `k73_nhom10`).
   - Nhấn `Import`, chọn file `.sql` của database từ thư mục project và nhấn `Go`.

## Tài khoản có sẵn

| Loại tài khoản | Username   | Password |
|----------------|------------|----------|
| **Owner**      | admin1     | 1        |
|                | admin2     | 1        |
| **Moderator**  | moderator1 | 1        |
|                | moderator2 | 1        |
| **Contributor**| user1      | 1        |
|                | user2      | 1        |
| **Observer**   | viewer1    | 1        |
|                | viewer2    | 1        |

## 1. Tổng quan Dự án

| Mục              | Chi tiết |
| **Tên Sản phẩm** | Hệ thống Quản lý Dự án (Project Management System) |
| **Mục đích**     | Quản lý vòng đời dự án, phân công nhiệm vụ (tasks), quản lý thành viên và phân quyền truy cập. |
| **Ngăn xếp CN**  | PHP (Backend Logic), MySQL (Database), HTML/CSS/JS (Frontend/Styling) |
| **Trạng thái**   | Đã hoàn thiện cấu trúc logic cơ bản cho các tác vụ CRUD (Thêm, Đọc, Sửa, Xóa) cho Dự án và Task, và Phân quyền. |

---

## 2. Cấu trúc Cơ sở Dữ liệu (MySQL)

Cơ sở dữ liệu có tên **`project_management_system`** bao gồm các bảng chính sau:

### A. Quản lý Dự án & Thành viên
*(File: `database/k73_nhom10.sql`)*

| Tên Bảng              | Mô tả & Các trường chính |
| **`projects`**        | Chứa thông tin tổng quan của dự án.<br>- `id`, `name`, `description`<br>- `status` (Đang chạy, Hoàn thành, Hết hạn)<br>- `progress` (số lượng thành viên)<br>- `owner_id`, `start_date`, `end_date` |
| **`project_members`** | Bảng liên kết giữa người dùng và dự án.<br>- `project_id`, `user_id`<br>- Xác định `role` (vai trò) của thành viên trong dự án cụ thể. |
| **`users`**           | Chứa thông tin tài khoản.<br>- `username`, `email`<br>- `password` (được mã hóa bằng **MD5**)<br>- `role` (vai trò toàn hệ thống: `owner`, `moderator`, `contributor`, `observer`). |
| **`lich_su`**         | Lưu lại lịch sử hoạt động (đăng nhập, đăng xuất). |

### B. Quản lý Nhiệm vụ (Task)
*(File: `database/k73_nhom10.sql`)*

| Tên Bảng            | Mô tả & Các trường chính |
| **`project_tasks`** | Chứa chi tiết nhiệm vụ.<br>- `project_id`, `title`, `description`<br>- Phân công: `assign_to`, `doing_by`, `done_by`<br>- `status`: `todo`, `doing`, `done` (Chờ duyệt), `approved`, `rejected`. |
| **`task_comments`** | Lưu trữ bình luận cho từng task.<br>- `task_id`, `user_id`, `content`. |

---

## 3. Các Tính năng Cốt lõi và Logic Backend (PHP)

Logic của hệ thống được chia thành các modules nhỏ, tập trung xử lý dữ liệu từ MySQL và hành động của người dùng.

### A. Quản lý Tài khoản & Phân quyền
* **`auth/login_register.php`**: Xử lý đăng nhập (check MD5 hash), đăng ký và tạo session.
* **`auth/session.php`**: Middleware kiểm tra đăng nhập.
* **`pages/adminsetting.php`**: Giao diện Admin để cấp quyền (`role`) cho user và duyệt các task đã hoàn thành.

### B. Quản lý Dự án
* **`pages/project_add.php`**: Tạo dự án mới, tự động set người tạo là `Owner` và thêm thành viên demo.
* **`pages/project_detail.php`**: Dashboard hiển thị thông tin dự án, task và thành viên.
* **`includes/update_status_project.php`**: Tự động cập nhật trạng thái "Hết hạn" và số lượng thành viên (`progress`).

### C. Quản lý Task (Nhiệm vụ)
* **`includes/add_task.php`**: Thêm task mới.
* **`includes/submit_doing.php`**: Chuyển trạng thái task sang `doing`, ghi nhận người làm.
* **`includes/submit_done.php`**: Chuyển trạng thái task sang `done` (chờ duyệt), ghi nhận người hoàn thành.
* **`pages/project_task.php`**: Xem chi tiết task và bình luận.

---

## 4. Ngăn xếp Công nghệ

* **Backend:** PHP (MySQLi)
* **Database:** MySQL
* **Frontend:** HTML5, CSS3, JavaScript (Basic)
* **Libraries:** Bootstrap Icons, FontAwesome

---

## 5. Các Luồng Chức Năng Chính (Functional Flows)

### A. Luồng Đăng Ký & Phân Quyền
1.  Người dùng nhập thông tin và **chọn Vai trò** (Owner, Moderator, Contributor...) tại form đăng ký.
2.  Hệ thống lưu vai trò này vào CSDL.
3.  Khi đăng nhập, hệ thống cấp quyền tương ứng (Session Role).
    * **Owner:** Toàn quyền (Tạo dự án, Duyệt task, Quản lý user).
    * **Contributor:** Chỉ xem, nhận task và nộp báo cáo.

### B. Vòng Đời Của Nhiệm Vụ (Task Lifecycle)
1.  **To-do:** Owner tạo task.
2.  **Doing:** Thành viên bấm "Nhận việc". Hệ thống ghi nhận người làm.
3.  **Done (Chờ duyệt):** Thành viên bấm "Nộp". Hệ thống ghi nhận người nộp.
4.  **Approved/Rejected:** Owner/Admin duyệt task.

---

## 6. Hướng Dẫn Sử Dụng (User Manual)

### 6.1. Dành cho Người dùng mới (Đăng ký & Đăng nhập)
1.  Truy cập trang chủ, chọn **"Đăng ký"**.
2.  Nhập Tên đăng nhập, Email, Mật khẩu.
3.  **Quan trọng:** Tại mục "Vai trò", hãy chọn đúng vị trí làm việc của bạn:
    * Chọn **Owner** nếu bạn là Quản lý dự án.
    * Chọn **Contributor** nếu bạn là nhân viên thực hiện.
4.  Nhấn Đăng ký và sau đó Đăng nhập vào hệ thống.

### 6.2. Dành cho Quản Lý Dự Án (Owner)
**a. Tạo dự án mới:**
* Trên thanh menu, chọn **"Thêm dự án"**.
* Điền tên dự án, mô tả, ngày bắt đầu và kết thúc.
* Nhấn **"Lưu"**. Bạn sẽ tự động trở thành Chủ sở hữu của dự án này.

**b. Quản lý Task (Giao việc):**
* Vào chi tiết dự án, tại cột "Danh sách công việc", chọn **"Thêm Task"**.
* Nhập tiêu đề và mô tả công việc cần làm. Task sẽ hiện ở trạng thái `To-do`.

**c. Duyệt Task (Nghiệm thu):**
* Truy cập **"Admin Setting"** hoặc trang chi tiết dự án.
* Tìm các task có trạng thái **"Done (Chờ duyệt)"**.
* Kiểm tra kết quả và nhấn nút **"Approve"** (Duyệt) hoặc **"Reject"** (Từ chối).

### 6.3. Dành cho Thành viên (Contributor)
**a. Nhận việc:**
* Truy cập dự án bạn tham gia.
* Tìm các task ở cột `To-do`.
* Nhấn vào task để xem chi tiết, sau đó nhấn nút **"Nhận việc"**. Trạng thái task sẽ chuyển sang `Doing`.

**b. Báo cáo hoàn thành:**
* Sau khi làm xong, vào lại task đó.
* Nhấn nút **"Nộp báo cáo"** (hoặc "Hoàn thành").
* Trạng thái chuyển sang `Done`. Chờ Owner duyệt kết quả.

**c. Thảo luận:**
* Kéo xuống dưới cùng của mỗi task để viết bình luận hoặc trao đổi với quản lý.

---

## 7. Kết luận
Hệ thống Quản lý Dự án đã đáp ứng được các nhu cầu cơ bản về quản lý tiến độ và làm việc nhóm. Với việc phân chia quy trình rõ ràng (Todo -> Doing -> Done -> Approved), hệ thống giúp minh bạch hóa quá trình đóng góp của từng thành viên.