# Bài tập lớn môn Internet và giao thức
## Cách cài đặt chương trình:
### Tải xuống xampp
### Tải xuống dự án, giải nén, chuyển thư mục dự án vào thư mục htdocs của xampp
### Chạy xampp-control với tư cách quản trị viên:
#### Chạy Apache, MySQL
#### Chạy phpmyadmin của MySQL trên đó:
##### Tạo database tên internet
##### Import file internet.sql trong thư mục dự án
### Có thể chạy lệnh sau để mọi người cùng mạng có thể truy cập:
#### netsh advfirewall firewall add rule name="Open Port 80" dir=in action=allow protocol=TCP localport=80
### Xong rồi thì truy cập: http://localhost/<tên thư mục dự án trong thư mục htdocs của xampp>
