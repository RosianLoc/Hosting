// Xử lý form đăng nhập
let currentVerifyCode = '';
let isVerificationStep = false;

document.addEventListener('DOMContentLoaded', function() {
    console.log('JavaScript loaded!');
    alert('JavaScript đã load!');
    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');
    const resendBtn = document.getElementById('resendBtn');
    console.log('Forms found:', {loginForm, registerForm, resendBtn});

    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            
            // Kiểm tra thông tin đăng nhập (demo)
            const savedUser = localStorage.getItem('user_' + username);
            
            if (savedUser) {
                const userData = JSON.parse(savedUser);
                if (userData.password === password) {
                    alert('Đăng nhập thành công!');
                    localStorage.setItem('currentUser', username);
                    window.location.href = 'list.html';
                } else {
                    showError('Mật khẩu không đúng!');
                }
            } else {
                showError('Tài khoản không tồn tại!');
            }
        });
    }

    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (!isVerificationStep) {
                // Bước 1: Gửi mã xác thực
                handleSendVerification();
            } else {
                // Bước 2: Xác thực mã
                handleVerifyCode();
            }
        });
    }
    
    if (resendBtn) {
        resendBtn.addEventListener('click', function() {
            sendVerificationCode();
        });
    }
});

function showError(message) {
    removeMessages();
    const errorDiv = document.createElement('div');
    errorDiv.className = 'error';
    errorDiv.textContent = message;
    document.querySelector('.auth-box').appendChild(errorDiv);
}

function showSuccess(message) {
    removeMessages();
    const successDiv = document.createElement('div');
    successDiv.className = 'success';
    successDiv.textContent = message;
    document.querySelector('.auth-box').appendChild(successDiv);
}

function removeMessages() {
    const messages = document.querySelectorAll('.error, .success, .verify-info');
    messages.forEach(msg => msg.remove());
}

function handleSendVerification() {
    console.log('handleSendVerification called');
    const username = document.getElementById('regUsername').value;
    const email = document.getElementById('email').value;
    const password = document.getElementById('regPassword').value;
    const confirmPassword = document.getElementById('confirmPassword').value;
    
    console.log('Form data:', {username, email, password, confirmPassword});
    
    // Kiểm tra thông tin cơ bản
    if (password !== confirmPassword) {
        showError('Mật khẩu xác nhận không khớp!');
        return;
    }
    
    if (localStorage.getItem('user_' + username)) {
        showError('Tên đăng nhập đã tồn tại!');
        return;
    }
    
    console.log('About to call sendVerificationCode');
    // Gửi mã xác thực
    sendVerificationCode();
    
    // Chuyển sang bước xác thực
    isVerificationStep = true;
    document.getElementById('verifyGroup').style.display = 'block';
    document.getElementById('registerBtn').textContent = 'Đăng ký';
    
    // Vô hiệu hóa các trường đã nhập
    document.getElementById('regUsername').disabled = true;
    document.getElementById('email').disabled = true;
    document.getElementById('regPassword').disabled = true;
    document.getElementById('confirmPassword').disabled = true;
}

function sendVerificationCode() {
    console.log('sendVerificationCode called');
    const email = document.getElementById('email').value;
    console.log('Email:', email);
    
    // Tạo mã xác thực ngẫu nhiên
    currentVerifyCode = Math.floor(100000 + Math.random() * 900000).toString();
    console.log('Generated code:', currentVerifyCode);
    
    // Hiển thị mã trực tiếp
    showVerifyInfo(`Mã xác thực: ${currentVerifyCode}`);
    
    // Hiển thị alert để đảm bảo thấy được
    alert(`Mã xác thực của bạn: ${currentVerifyCode}`);
}

function handleVerifyCode() {
    const username = document.getElementById('regUsername').value;
    const email = document.getElementById('email').value;
    const password = document.getElementById('regPassword').value;
    const verifyCode = document.getElementById('verifyCode').value;
    
    if (!verifyCode) {
        showError('Vui lòng nhập mã xác thực');
        return;
    }
    
    // Kiểm tra mã trực tiếp
    if (verifyCode === currentVerifyCode) {
        // Lưu thông tin người dùng
        const userData = {
            username: username,
            email: email,
            password: password,
            verified: true
        };
        
        localStorage.setItem('user_' + username, JSON.stringify(userData));
        showSuccess('Đăng ký thành công! Chuyển đến trang đăng nhập...');
        
        setTimeout(() => {
            window.location.href = 'login.html';
        }, 2000);
    } else {
        showError('Mã xác thực không đúng!');
    }
}

function showVerifyInfo(message) {
    removeMessages();
    const infoDiv = document.createElement('div');
    infoDiv.className = 'verify-info';
    infoDiv.textContent = message;
    document.querySelector('.auth-box').appendChild(infoDiv);
}