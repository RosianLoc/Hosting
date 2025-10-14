// Kiểm tra trạng thái đăng nhập khi tải trang
document.addEventListener('DOMContentLoaded', function() {
    const currentUser = localStorage.getItem('currentUser');
    const loginBox = document.getElementById('login-box');
    
    if (currentUser && loginBox) {
        // Nếu đã đăng nhập, hiển thị tên người dùng và nút đăng xuất
        loginBox.innerHTML = `
            <span>Xin chào, ${currentUser}</span>
            <button onclick="logout()" style="margin-left: 10px; padding: 5px 10px; background: #dc3545; color: white; border: none; border-radius: 3px; cursor: pointer;">Đăng xuất</button>
        `;
    }
});

// Hàm đăng xuất
function logout() {
    localStorage.removeItem('currentUser');
    alert('Đã đăng xuất thành công!');
    location.reload();
}