<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สมัครสมาชิก - ระบบยืม-คืนอุปกรณ์กีฬา</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Sarabun', 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 25%, #f093fb 50%, #4facfe 75%, #00f2fe 100%);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: auto; 
            padding: 40px 20px; 
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        body::before {
            content: '';
            position: fixed;
            top: -50%;
            right: -10%;
            width: 500px;
            height: 500px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
            z-index: 0;
        }

        body::after {
            content: '';
            position: fixed;
            bottom: -10%;
            left: -5%;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 8s ease-in-out infinite reverse;
            z-index: 0;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(30px); }
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .register-wrapper {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 500px;
            padding: 20px;
        }

        .register-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 25px;
            padding: 50px 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.2);
            animation: slideUp 0.6s ease-out;
        }

        .register-title {
            font-size: 28px;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-align: center;
            margin-bottom: 30px;
            position: relative;
            padding-bottom: 15px;
        }

        .register-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 70px;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            border-radius: 2px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-label {
            display: block;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .form-control {
            padding: 12px 14px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 14px;
            transition: all 0.3s ease;
            background: #f8f9fa;
            font-family: 'Sarabun', sans-serif;
            width: 100%;
        }

        .form-control:focus {
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            outline: none;
        }

        .form-control::placeholder {
            color: #999;
        }

        .button-group {
            display: flex;
            gap: 12px;
            justify-content: center;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .btn-submit,
        .btn-reset {
            flex: 1;
            min-width: 120px;
            padding: 12px 24px;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Sarabun', sans-serif;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-submit {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.4);
            background: linear-gradient(135deg, #764ba2, #667eea);
        }

        .btn-submit:active {
            transform: translateY(-1px);
        }

        .btn-reset {
            background: #f0f0f0;
            color: #667eea;
            border: 2px solid #667eea;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .btn-reset:hover {
            transform: translateY(-2px);
            background: white;
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.2);
        }

        .btn-reset:active {
            transform: translateY(-1px);
        }

        .login-link {
            text-align: center;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
        }

        .login-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 15px;
        }

        .login-link a:hover {
            color: #764ba2;
            gap: 12px;
        }

        .login-link a i {
            font-size: 16px;
        }

        .info-box {
            background: #f0f4ff;
            border-left: 4px solid #667eea;
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 25px;
            font-size: 13px;
            color: #555;
        }

        .info-box i {
            color: #667eea;
            margin-right: 8px;
        }
    </style>
</head>

<body>
    <div class="register-wrapper">
        <div class="register-card">
            <!-- Title -->
            <h3 class="register-title">
                <i class="fas fa-user-plus"></i> สมัครสมาชิก
            </h3>

            <!-- Info Box -->
            <div class="info-box">
                <i class="fas fa-info-circle"></i>
                กรุณากรอกข้อมูลให้ครบถ้วน เพื่อสมัครเป็นเจ้าหน้าที่
            </div>

            <form method="POST" action="row_regi.php">
                <!-- รหัสเจ้าหน้าที่ -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-id-card" style="color: #667eea;"></i> รหัสเจ้าหน้าที่
                    </label>
                    <input type="text" name="officerid" class="form-control" required maxlength="8" placeholder="เช่น th123456">
                </div>

                <!-- คำนำหน้า -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-crown" style="color: #764ba2;"></i> คำนำหน้า
                    </label>
                    <select name="prefix" class="form-control" required>
                        <option value="">-- เลือก --</option>
                        <option value="นาย">นาย</option>
                        <option value="นางสาว">นางสาว</option>
                        <option value="นาง">นาง</option>
                    </select>
                </div>

                <!-- ชื่อ -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-signature" style="color: #f093fb;"></i> ชื่อ
                    </label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <!-- นามสกุล -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-signature" style="color: #f093fb;"></i> นามสกุล
                    </label>
                    <input type="text" name="lastname" class="form-control" required>
                </div>

                <!-- Username -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-user" style="color: #4facfe;"></i> Username
                    </label>
                    <input type="text" name="username" maxlength="10" class="form-control" required placeholder="ชื่อผู้ใช้ (ไม่เกิน 10 ตัว)">
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-lock" style="color: #00f2fe;"></i> Password
                    </label>
                    <input type="password" name="password" minlength="4" maxlength="10" class="form-control" required placeholder="รหัสผ่าน (4-10 ตัว)" title="รหัสผ่านต้องมีอย่างน้อย 4 ตัว และไม่เกิน 10 ตัว">
                </div>

                <!-- Buttons -->
                <div class="button-group">
                    <button type="submit" name="submit" class="btn-submit">
                        <i class="fas fa-check"></i> บันทึก
                    </button>
                    <button type="reset" name="cancel" class="btn-reset">
                        <i class="fas fa-redo"></i> ยกเลิก
                    </button>
                </div>
            </form>

            <!-- Login Link -->
            <div class="login-link">
                <a href="log.php">
                    <i class="fas fa-sign-in-alt"></i>
                    <span>กลับไปหน้าเข้าสู่ระบบ</span>
                </a>
            </div>
        </div>
    </div>

    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>