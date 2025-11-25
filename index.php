<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tik Tok Followers Generator</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #000000, #333333);
            color: white;
            min-height: 100vh;
            overflow-x: hidden;
        }
        
        .main-wrapper {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        header {
            text-align: center;
            padding: 20px 0;
        }
        
        .branding-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin-bottom: 30px;
        }
        
        .logo-img-1, .logo-img-2 {
            height: 50px;
        }
        
        .after-header-wrapper {
            text-align: center;
            margin-bottom: 40px;
        }
        
        h1 {
            font-size: 3rem;
            margin-bottom: 10px;
            background: linear-gradient(45deg, #FF0050, #00F2EA);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        h4 {
            font-size: 1.2rem;
            opacity: 0.8;
            margin-bottom: 30px;
        }
        
        .generator-status {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 20px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .generator-status-content {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            gap: 20px;
        }
        
        .status-item-wrapper {
            text-align: center;
        }
        
        .status-label {
            display: block;
            font-size: 0.9rem;
            opacity: 0.7;
            margin-bottom: 5px;
        }
        
        .status-dynamic {
            font-size: 1.1rem;
            font-weight: bold;
            color: #00F2EA;
        }
        
        .main-content {
            position: relative;
        }
        
        .generator-wrapper {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 40px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            max-width: 500px;
            margin: 0 auto;
        }
        
        .form-wrapper {
            text-align: center;
        }
        
        .logo-img-gen {
            height: 60px;
            margin-bottom: 20px;
        }
        
        .label {
            font-size: 1.1rem;
            margin-bottom: 15px;
            color: #00F2EA;
        }
        
        .input-wrapper {
            position: relative;
            margin-bottom: 25px;
        }
        
        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            height: 20px;
        }
        
        .s-input {
            width: 100%;
            padding: 15px 15px 15px 45px;
            border: none;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.9);
            font-size: 1rem;
            outline: none;
        }
        
        .tkt-btn {
            background: linear-gradient(45deg, #FF0050, #00F2EA);
            color: white;
            padding: 15px 40px;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.3s ease;
            display: inline-block;
        }
        
        .tkt-btn:hover {
            transform: translateY(-2px);
        }
        
        .bg-detail {
            position: absolute;
            bottom: -50px;
            right: -50px;
            opacity: 0.1;
            z-index: -1;
        }
        
        .bt-detail-img {
            height: 300px;
        }
        
        @media (max-width: 768px) {
            h1 {
                font-size: 2rem;
            }
            
            .generator-wrapper {
                padding: 30px 20px;
            }
            
            .generator-status-content {
                flex-direction: column;
                gap: 15px;
            }
        }
        
        .animated {
            animation-duration: 1s;
            animation-fill-mode: both;
        }
        
        .bounceIn {
            animation-name: bounceIn;
        }
        
        .animation-delay-400 {
            animation-delay: 0.4s;
        }
        
        .animation-delay-600 {
            animation-delay: 0.6s;
        }
        
        .animation-delay-800 {
            animation-delay: 0.8s;
        }
        
        .animation-delay-1000 {
            animation-delay: 1s;
        }
        
        @keyframes bounceIn {
            from, 20%, 40%, 60%, 80%, to {
                animation-timing-function: cubic-bezier(0.215, 0.610, 0.355, 1.000);
            }
            0% {
                opacity: 0;
                transform: scale3d(.3, .3, .3);
            }
            20% {
                transform: scale3d(1.1, 1.1, 1.1);
            }
            40% {
                transform: scale3d(.9, .9, .9);
            }
            60% {
                opacity: 1;
                transform: scale3d(1.03, 1.03, 1.03);
            }
            80% {
                transform: scale3d(.97, .97, .97);
            }
            to {
                opacity: 1;
                transform: scale3d(1, 1, 1);
            }
        }
    </style>
</head>
<body>	
    <div class="main-wrapper">			
        <header>					
            <div class="branding-wrapper">						
                <img src="https://via.placeholder.com/50x50/FF0050/ffffff?text=TT" class="logo-img-1" alt="Tik Tok" />
                <img src="https://via.placeholder.com/150x50/ffffff/FF0050?text=TikTok" class="logo-img-2" alt="Tik Tok" />
            </div>
        </header>
        
        <div class="after-header-wrapper">
            <h1>Followers Generator</h1>
            <h4>Get free followers for your Tik Tok account.</h4>
            <div class="generator-status">
                <div class="generator-status-content">
                    <div class="status-item-wrapper animated bounceIn animation-delay-400">
                        <span class="status-label">Status:</span>
                        <span id="status" class="status-dynamic">Online</span>
                    </div>
                    <div class="status-item-wrapper status-item-wrapper-2 animated bounceIn animation-delay-600">
                        <span class="status-label">Last Update:</span>
                        <span id="date" class="status-dynamic">Just Now</span>
                    </div>
                    <div class="status-item-wrapper animated bounceIn animation-delay-800">
                        <span class="status-label">Online Users:</span>
                        <span id="online-count" class="status-dynamic">2,847</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="main-content">
            <div class="container">
                <div class="generator-wrapper">
                    <div class="generator-content">								
                        <div class="form-wrapper">
                            <img src="https://via.placeholder.com/60x60/FF0050/ffffff?text=TT" class="logo-img-gen" alt="Tik Tok" />
                            <div class="label animated bounceIn animation-delay-400">Your Tik Tok Username</div>
                            <div class="animated bounceIn animation-delay-600">
                                <div class="input-wrapper username-wrapper">
                                    <img src="https://via.placeholder.com/20x20/666666/ffffff?text=@" class="input-icon" />
                                    <input type="text" id="player-username" class="s-input" placeholder="Username..." />
                                </div>
                            </div>
                            <div class="button-wrapper animated bounceIn animation-delay-1000">
                                <div id="proc-btn-1" class="tkt-btn" onclick="redirectToCPA()">
                                    <span>Connect</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-detail">
                <img src="https://via.placeholder.com/300x300/333333/666666?text=TikTok" class="bt-detail-img" />
            </div>
        </div>		
    </div>

    <script>
        function redirectToCPA() {
            var username = document.getElementById('player-username').value;
            if (!username || username.trim() === '') {
                alert('Please enter your Tik Tok username first!');
                return;
            }
            
            // إضافة تأثير تحميل
            var btn = document.getElementById('proc-btn-1');
            btn.innerHTML = '<span>Connecting...</span>';
            btn.style.opacity = '0.7';
            
            // الانتقال إلى رابط CPA بعد تأخير بسيط
            setTimeout(function() {
                window.location.href = "https://redirectapps.org/cl/i/xp6r8v";
            }, 1500);
        }
        
        // تحديث الوقت تلقائياً
        function updateTime() {
            const now = new Date();
            document.getElementById('date').textContent = now.toLocaleTimeString();
        }
        
        // تحديث عدد المستخدمين عشوائياً
        function updateUserCount() {
            const baseCount = 2847;
            const randomChange = Math.floor(Math.random() * 10) - 5;
            document.getElementById('online-count').textContent = (baseCount + randomChange).toLocaleString();
        }
        
        // التشغيل الأولي
        updateTime();
        updateUserCount();
        
        // تحديث كل 5 ثواني
        setInterval(updateTime, 5000);
        setInterval(updateUserCount, 10000);
        
        // إدخال تلقائي عند الضغط على Enter
        document.getElementById('player-username').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                redirectToCPA();
            }
        });
    </script>
</body>
</html>