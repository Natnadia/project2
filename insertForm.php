<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>บันทึกข้อมูลพนักงาน</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #ffe6f7 0%, #e3f0ff 100%);
            font-family: 'Kanit', 'Segoe UI', Arial, sans-serif;
            color: #6d4c41;
        }
        h1, h2, h3, h4, h5, h6, .btn, .form-control, label, th, td, .alert {
            font-family: 'Kanit', 'Segoe UI', Arial, sans-serif !important;
        }
        .container {
            background: #fff0fa;
            border-radius: 24px;
            box-shadow: 0 4px 32px 0 rgba(255, 182, 193, 0.13);
            padding: 2.5rem 2.5rem 2.2rem 2.5rem;
            margin-top: 2rem;
            max-width: 700px;
            border: 2px solid #ffe0f0;
        }
        h2, h3 {
            font-weight: 500;
            letter-spacing: 1.2px;
            color: #b388ff;
        }
        .form-control, .btn {
            border-radius: 16px;
            font-size: 1.05rem;
            padding-top: 0.38rem;
            padding-bottom: 0.38rem;
            padding-left: 1.2rem;
            padding-right: 1.2rem;
        }
        .btn {
            font-weight: 400;
            border-width: 1.5px;
            letter-spacing: 0.5px;
            transition: all 0.18s;
            box-shadow: 0 2px 8px 0 rgba(255, 182, 193, 0.08);
        }
        .btn-primary {
            background: linear-gradient(90deg, #f8bbd0 0%, #b388ff 100%);
            border: none;
            color: #fff;
        }
        .btn-primary:hover {
            background: linear-gradient(90deg, #b388ff 0%, #f8bbd0 100%);
            color: #fff;
        }
        .btn-danger {
            background: linear-gradient(90deg, #ffb3ba 0%, #ffdfba 100%);
            border: none;
            color: #a94442;
        }
        .btn-danger:hover {
            background: linear-gradient(90deg, #ffdfba 0%, #ffb3ba 100%);
            color: #a94442;
        }
        .btn-warning {
            background: linear-gradient(90deg, #fff5ba 0%, #baffc9 100%);
            border: none;
            color: #6d4c41;
        }
        .btn-warning:hover {
            background: linear-gradient(90deg, #baffc9 0%, #fff5ba 100%);
            color: #6d4c41;
        }
        .btn-success {
            background: linear-gradient(90deg, #baffc9 0%, #bae1ff 100%);
            border: none;
            color: #388e3c;
        }
        .btn-success:hover {
            background: linear-gradient(90deg, #bae1ff 0%, #baffc9 100%);
            color: #388e3c;
        }
        .alert {
            border-radius: 14px;
            font-size: 1.05rem;
            background: #ffe0f0;
            color: #b388ff;
            border: 1.5px solid #f8bbd0;
        }
        .form-control:focus {
            box-shadow: 0 0 0 2px #f8bbd0;
            border-color: #f8bbd0;
        }
        label {
            font-weight: 400;
            color: #b388ff;
        }
        hr {
            border-top: 2px dashed #f8bbd0;
        }
        @media (max-width: 900px) {
            .container { padding: 1rem; max-width: 100vw; }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="text-center mb-4">บันทึกข้อมูลพนักงาน</h1>
        <form action="showData.php" method="post">
            <div class="form-group my-3">
                <label for="firstname" class="fs-4">ชื่อ</label>
                <input type="text" name="fname" class="form-control" required>
            </div>
            <div class="form-group my-3">
                <label for="lastname" class="fs-4">นามสกุล</label>
                <input type="text" name="lname" class="form-control" required>
            </div>
            <div class="form-group my-3">
                <label for="department" class="fs-4">แผนก</label>
                <input type="text" name="department" class="form-control" required>
            </div>
            <div class="form-group my-3">
                <label for="salary" class="fs-4">เงินเดือน</label>
                <input type="text" name="salary" class="form-control" required>
            </div>
            <div class="text-center d-flex gap-2 flex-wrap justify-content-center mt-4">
                <input type="submit" value="บันทึกข้อมูล" class="btn btn-success btn-sm" style="min-width:100px;">
                <input type="reset" value="ล้างข้อมูล" class="btn btn-danger btn-sm" style="min-width:100px;">
                <a href="index.php" class="btn btn-primary btn-sm" style="min-width:100px;">กลับหน้าแรก</a>
            </div>
        </form>
    </div>
</body>
</html>