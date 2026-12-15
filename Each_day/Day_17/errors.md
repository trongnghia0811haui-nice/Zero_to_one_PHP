-Trong hàm e() dùng để ngăn chặn việc kẻ gian dùng các dữ liệu có thể ghi từ input để lấy cắp thông tin người dùng. Trong hàm e() có hàm htmlspecialchars() để trình duyệt không xem các ký tự đặc biệt (<, >, ", ') trong chuỗi là các câu lệnh mà chỉ là 1 chuỗi ký tự. 
  +Việc dùng ở mọi chỗ in dữ liệu ra HTML nhưng chủ yếu là phần output để máy tính không xem đó là mã HTML/JavaScript của trang web.

-Dữ liệu từ Form trả về theo get, post là kiểu string. 

-Dùng so sánh chặt chẽ trong php; vì trong PHP, số 0 bị coi là false khi so sánh lỏng (==). Ví dụ trong bài về hàm stripos() lọc kết quả không phân biệt chữ hoa/thường, nhưng lại trả về vị trí. Nên dùng !== false