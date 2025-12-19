<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đếm ngược ngày đến tết nguyên dán, tết dương lịch, giáng sinh và các ngày lễ khác</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h1 {
            font-size: 24px;
            color: #333;
            margin-bottom: 10px;
        }
        .header p {
            font-size: 14px;
            color: #666;
        }
        .countdown-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }
        .countdown-box {
            background: linear-gradient(135deg, #c41e3a 0%, #8b0000 100%);
            border-radius: 10px;
            padding: 20px;
            color: white;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
            text-align: center;
        }
        .countdown-box::before {
            content: '★';
            position: absolute;
            font-size: 100px;
            color: rgba(255, 215, 0, 0.3);
            top: -20px;
            right: -20px;
        }
        .box-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
            text-align: left;
        }
        .box-subtitle {
            font-size: 14px;
            margin-bottom: 5px;
        }
        .box-lunar-date {
            font-size: 12px;
            margin-bottom: 15px;
            font-style: italic;
        }
        .countdown-display {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin: 20px 0;
        }
        .time-unit {
            background: #D4AF37;
            background: linear-gradient(135deg, #FFD700 0%, #DAA520 100%);
            border-radius: 8px;
            padding: 15px 10px;
            text-align: center;
            min-width: 70px;
            color: #333;
        }
        .time-value {
            font-size: 28px;
            font-weight: bold;
            display: block;
        }
        .time-label {
            font-size: 12px;
            margin-top: 5px;
            display: block;
        }
        .box-date-info {
            font-size: 13px;
            margin-top: 15px;
        }
        .box-link {
            display: inline-block;
            margin-top: 10px;
            color: #ffe066;
            text-decoration: underline;
            font-size: 13px;
        }
        @media (max-width: 768px) {
            .countdown-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Đếm ngược ngày đến tết nguyên dán, tết dương lịch, giáng sinh và các ngày lễ khác</h1>
        <p>Công cụ đếm ngược con bào nhiều ngày nhà đến tết nguyên đán, tết tây, giáng sinh, lễ 30/4, lễ quốc tế, lễ quốc tế phụ nữ, năm nữa các ngày lễ quan trọng khác trong năm.</p>
    </div>

    <div class="countdown-grid">
        <!-- 1. Tết Nguyên Đán -->
        <div class="countdown-box">
            <div class="box-title">1. Tết nguyên đán (tết âm lịch)</div>
            <div class="box-subtitle">Còn <span id="tet-days"></span> ngày nữa đến tết nguyên đán năm 2026</div>
            <div class="box-lunar-date">(Quy đổi thành tháng: <span id="tet-months"></span>)</div>
            
            <div class="countdown-display">
                <div class="time-unit">
                    <span class="time-value" id="tet-d">0</span>
                    <span class="time-label">Ngày</span>
                </div>
                <div class="time-unit">
                    <span class="time-value" id="tet-h">0</span>
                    <span class="time-label">Giờ</span>
                </div>
                <div class="time-unit">
                    <span class="time-value" id="tet-m">0</span>
                    <span class="time-label">Phút</span>
                </div>
                <div class="time-unit">
                    <span class="time-value" id="tet-s">0</span>
                    <span class="time-label">Giây</span>
                </div>
            </div>
            
            <div class="box-date-info">Ngày diễn ra (theo dương lịch): Thứ 3, 17/02/2026</div>
            <a href="#" class="box-link">Tìm hiểu về tết nguyên đán</a>
        </div>

        <!-- 2. Tết Tây -->
        <div class="countdown-box">
            <div class="box-title">2. Tết tây (tết dương lịch)</div>
            <div class="box-subtitle">Còn <span id="newyear-days"></span> ngày nữa đến tết tây năm 2026</div>
            <div class="box-lunar-date">(Quy đổi thành tháng: <span id="newyear-months"></span>)</div>
            
            <div class="countdown-display">
                <div class="time-unit">
                    <span class="time-value" id="newyear-d">0</span>
                    <span class="time-label">Ngày</span>
                </div>
                <div class="time-unit">
                    <span class="time-value" id="newyear-h">0</span>
                    <span class="time-label">Giờ</span>
                </div>
                <div class="time-unit">
                    <span class="time-value" id="newyear-m">0</span>
                    <span class="time-label">Phút</span>
                </div>
                <div class="time-unit">
                    <span class="time-value" id="newyear-s">0</span>
                    <span class="time-label">Giây</span>
                </div>
            </div>
            
            <div class="box-date-info">Ngày diễn ra (dương lịch): Thứ 5, 01/01/2026</div>
            <a href="#" class="box-link">Tìm hiểu về tết tây</a>
        </div>

        <!-- 3. Giáng Sinh -->
        <div class="countdown-box">
            <div class="box-title">3. Giáng sinh (noel)</div>
            <div class="box-subtitle">Còn <span id="christmas-days"></span> ngày nữa đến giáng sinh năm 2025</div>
            <div class="box-lunar-date">(Quy đổi thành tháng: <span id="christmas-months"></span>)</div>
            
            <div class="countdown-display">
                <div class="time-unit">
                    <span class="time-value" id="christmas-d">0</span>
                    <span class="time-label">Ngày</span>
                </div>
                <div class="time-unit">
                    <span class="time-value" id="christmas-h">0</span>
                    <span class="time-label">Giờ</span>
                </div>
                <div class="time-unit">
                    <span class="time-value" id="christmas-m">0</span>
                    <span class="time-label">Phút</span>
                </div>
                <div class="time-unit">
                    <span class="time-value" id="christmas-s">0</span>
                    <span class="time-label">Giây</span>
                </div>
            </div>
            
            <div class="box-date-info">Ngày diễn ra (dương lịch): Thứ 5, 25/12/2025</div>
            <a href="#" class="box-link">Tìm hiểu về lễ giáng sinh</a>
        </div>

        <!-- 4. Lễ 30/4 -->
        <div class="countdown-box">
            <div class="box-title">4. Lễ 30/4 (ngày giải phóng miền nam)</div>
            <div class="box-subtitle">Còn <span id="liberation-days"></span> ngày nữa đến lễ 30/4 năm 2026</div>
            <div class="box-lunar-date">(Quy đổi thành tháng: <span id="liberation-months"></span>)</div>
            
            <div class="countdown-display">
                <div class="time-unit">
                    <span class="time-value" id="liberation-d">0</span>
                    <span class="time-label">Ngày</span>
                </div>
                <div class="time-unit">
                    <span class="time-value" id="liberation-h">0</span>
                    <span class="time-label">Giờ</span>
                </div>
                <div class="time-unit">
                    <span class="time-value" id="liberation-m">0</span>
                    <span class="time-label">Phút</span>
                </div>
                <div class="time-unit">
                    <span class="time-value" id="liberation-s">0</span>
                    <span class="time-label">Giây</span>
                </div>
            </div>
            
            <div class="box-date-info">Ngày diễn ra (dương lịch): Thứ 5, 30/04/2026</div>
            <a href="#" class="box-link">Tìm hiểu về lễ 30/4</a>
        </div>

        <!-- 5. Lễ 8/3 -->
        <div class="countdown-box">
            <div class="box-title">5. Lễ 8/3 (ngày quốc tế phụ nữ)</div>
            <div class="box-subtitle">Còn <span id="women-days"></span> ngày nữa đến lễ 8/3 năm 2026</div>
            <div class="box-lunar-date">(Quy đổi thành tháng: <span id="women-months"></span>)</div>
            
            <div class="countdown-display">
                <div class="time-unit">
                    <span class="time-value" id="women-d">0</span>
                    <span class="time-label">Ngày</span>
                </div>
                <div class="time-unit">
                    <span class="time-value" id="women-h">0</span>
                    <span class="time-label">Giờ</span>
                </div>
                <div class="time-unit">
                    <span class="time-value" id="women-m">0</span>
                    <span class="time-label">Phút</span>
                </div>
                <div class="time-unit">
                    <span class="time-value" id="women-s">0</span>
                    <span class="time-label">Giây</span>
                </div>
            </div>
            
            <div class="box-date-info">Ngày diễn ra (dương lịch): Chủ nhật, 08/03/2026</div>
            <a href="#" class="box-link">Tìm hiểu về ngày quốc tế phụ nữ</a>
        </div>

        <!-- 6. Lễ 20/11 -->
        <div class="countdown-box">
            <div class="box-title">6. Lễ 20/11 (ngày nhà giáo việt nam)</div>
            <div class="box-subtitle">Còn <span id="teacher-days"></span> ngày nữa đến lễ 20/11 năm 2026</div>
            <div class="box-lunar-date">(Quy đổi thành tháng: <span id="teacher-months"></span>)</div>
            
            <div class="countdown-display">
                <div class="time-unit">
                    <span class="time-value" id="teacher-d">0</span>
                    <span class="time-label">Ngày</span>
                </div>
                <div class="time-unit">
                    <span class="time-value" id="teacher-h">0</span>
                    <span class="time-label">Giờ</span>
                </div>
                <div class="time-unit">
                    <span class="time-value" id="teacher-m">0</span>
                    <span class="time-label">Phút</span>
                </div>
                <div class="time-unit">
                    <span class="time-value" id="teacher-s">0</span>
                    <span class="time-label">Giây</span>
                </div>
            </div>
            
            <div class="box-date-info">Ngày diễn ra (dương lịch): Thứ 6, 20/11/2026</div>
            <a href="#" class="box-link">Tìm hiểu về ngày nhà giáo Việt Nam</a>
        </div>

        <!-- 7. Lễ 20/10 -->
        <div class="countdown-box">
            <div class="box-title">7. Lễ 20/10 (ngày phụ nữ việt nam)</div>
            <div class="box-subtitle">Còn <span id="vnwomen-days"></span> ngày nữa đến lễ 20/10 năm 2026</div>
            <div class="box-lunar-date">(Quy đổi thành tháng: <span id="vnwomen-months"></span>)</div>
            
            <div class="countdown-display">
                <div class="time-unit">
                    <span class="time-value" id="vnwomen-d">0</span>
                    <span class="time-label">Ngày</span>
                </div>
                <div class="time-unit">
                    <span class="time-value" id="vnwomen-h">0</span>
                    <span class="time-label">Giờ</span>
                </div>
                <div class="time-unit">
                    <span class="time-value" id="vnwomen-m">0</span>
                    <span class="time-label">Phút</span>
                </div>
                <div class="time-unit">
                    <span class="time-value" id="vnwomen-s">0</span>
                    <span class="time-label">Giây</span>
                </div>
            </div>
            
            <div class="box-date-info">Ngày diễn ra (dương lịch): Thứ 3, 20/10/2026</div>
            <a href="#" class="box-link">Tìm hiểu về ngày phụ nữ Việt Nam</a>
        </div>

        <!-- 8. Trung Thu -->
        <div class="countdown-box">
            <div class="box-title">8. Trung thu (tết thiếu nhi)</div>
            <div class="box-subtitle">Còn <span id="midautumn-days"></span> ngày nữa đến trung thu năm 2026</div>
            <div class="box-lunar-date">(Quy đổi thành tháng: <span id="midautumn-months"></span>)</div>
            
            <div class="countdown-display">
                <div class="time-unit">
                    <span class="time-value" id="midautumn-d">0</span>
                    <span class="time-label">Ngày</span>
                </div>
                <div class="time-unit">
                    <span class="time-value" id="midautumn-h">0</span>
                    <span class="time-label">Giờ</span>
                </div>
                <div class="time-unit">
                    <span class="time-value" id="midautumn-m">0</span>
                    <span class="time-label">Phút</span>
                </div>
                <div class="time-unit">
                    <span class="time-value" id="midautumn-s">0</span>
                    <span class="time-label">Giây</span>
                </div>
            </div>
            
            <div class="box-date-info">Ngày diễn ra (theo dương lịch): Thứ 6, 25/09/2026</div>
            <a href="#" class="box-link">Tìm hiểu về trung thu</a>
        </div>

        <!-- 9. Lễ Phật Đản -->
        <div class="countdown-box">
            <div class="box-title">9. Lễ Phật đản (rằm tháng 4)</div>
            <div class="box-subtitle">Còn <span id="buddha-days"></span> ngày nữa đến lễ Phật đản năm 2026</div>
            <div class="box-lunar-date">(Quy đổi thành tháng: <span id="buddha-months"></span>)</div>
            
            <div class="countdown-display">
                <div class="time-unit">
                    <span class="time-value" id="buddha-d">0</span>
                    <span class="time-label">Ngày</span>
                </div>
                <div class="time-unit">
                    <span class="time-value" id="buddha-h">0</span>
                    <span class="time-label">Giờ</span>
                </div>
                <div class="time-unit">
                    <span class="time-value" id="buddha-m">0</span>
                    <span class="time-label">Phút</span>
                </div>
                <div class="time-unit">
                    <span class="time-value" id="buddha-s">0</span>
                    <span class="time-label">Giây</span>
                </div>
            </div>
            
            <div class="box-date-info">Ngày diễn ra (theo dương lịch): Chủ nhật, 31/05/2026</div>
            <a href="#" class="box-link">Tìm hiểu về Phật đản</a>
        </div>

        <!-- 10. Lễ Vu Lan -->
        <div class="countdown-box">
            <div class="box-title">10. Lễ vu lan (rằm tháng 7)</div>
            <div class="box-subtitle">Còn <span id="vulan-days"></span> ngày nữa đến lễ vu lan năm 2026</div>
            <div class="box-lunar-date">(Quy đổi thành tháng: <span id="vulan-months"></span>)</div>
            
            <div class="countdown-display">
                <div class="time-unit">
                    <span class="time-value" id="vulan-d">0</span>
                    <span class="time-label">Ngày</span>
                </div>
                <div class="time-unit">
                    <span class="time-value" id="vulan-h">0</span>
                    <span class="time-label">Giờ</span>
                </div>
                <div class="time-unit">
                    <span class="time-value" id="vulan-m">0</span>
                    <span class="time-label">Phút</span>
                </div>
                <div class="time-unit">
                    <span class="time-value" id="vulan-s">0</span>
                    <span class="time-label">Giây</span>
                </div>
            </div>
            
            <div class="box-date-info">Ngày diễn ra (theo dương lịch): Thứ 5, 27/08/2026</div>
            <a href="#" class="box-link">Tìm hiểu về lễ vu lan</a>
        </div>

        <!-- 11. Lễ Quốc Khánh -->
        <div class="countdown-box">
            <div class="box-title">11. Lễ quốc khánh</div>
            <div class="box-subtitle">Còn <span id="national-days"></span> ngày nữa đến lễ quốc khánh năm 2026</div>
            <div class="box-lunar-date">(Quy đổi thành tháng: <span id="national-months"></span>)</div>
            
            <div class="countdown-display">
                <div class="time-unit">
                    <span class="time-value" id="national-d">0</span>
                    <span class="time-label">Ngày</span>
                </div>
                <div class="time-unit">
                    <span class="time-value" id="national-h">0</span>
                    <span class="time-label">Giờ</span>
                </div>
                <div class="time-unit">
                    <span class="time-value" id="national-m">0</span>
                    <span class="time-label">Phút</span>
                </div>
                <div class="time-unit">
                    <span class="time-value" id="national-s">0</span>
                    <span class="time-label">Giây</span>
                </div>
            </div>
            
            <div class="box-date-info">Ngày diễn ra (dương lịch): Thứ 4, 02/09/2026</div>
            <a href="#" class="box-link">Tìm hiểu về quốc khánh</a>
        </div>

        <!-- 12. Lễ Tình Nhân -->
        <div class="countdown-box">
            <div class="box-title">12. Lễ tình nhân</div>
            <div class="box-subtitle">Còn <span id="valentine-days"></span> ngày nữa đến lễ tình nhân năm 2026</div>
            <div class="box-lunar-date">(Quy đổi thành tháng: <span id="valentine-months"></span>)</div>
            
            <div class="countdown-display">
                <div class="time-unit">
                    <span class="time-value" id="valentine-d">0</span>
                    <span class="time-label">Ngày</span>
                </div>
                <div class="time-unit">
                    <span class="time-value" id="valentine-h">0</span>
                    <span class="time-label">Giờ</span>
                </div>
                <div class="time-unit">
                    <span class="time-value" id="valentine-m">0</span>
                    <span class="time-label">Phút</span>
                </div>
                <div class="time-unit">
                    <span class="time-value" id="valentine-s">0</span>
                    <span class="time-label">Giây</span>
                </div>
            </div>
            
            <div class="box-date-info">Ngày diễn ra (dương lịch): Thứ 7, 14/02/2026</div>
            <a href="#" class="box-link">Tìm hiểu về lễ tình nhân</a>
        </div>

        <!-- 13. Ngày Quốc Tế Thiếu Nhi -->
        <div class="countdown-box">
            <div class="box-title">13. Ngày quốc tế thiếu nhi</div>
            <div class="box-subtitle">Còn <span id="children-days"></span> ngày nữa đến ngày quốc tế thiếu nhi năm 2026</div>
            <div class="box-lunar-date">(Quy đổi thành tháng: <span id="children-months"></span>)</div>
            
            <div class="countdown-display">
                <div class="time-unit">
                    <span class="time-value" id="children-d">0</span>
                    <span class="time-label">Ngày</span>
                </div>
                <div class="time-unit">
                    <span class="time-value" id="children-h">0</span>
                    <span class="time-label">Giờ</span>
                </div>
                <div class="time-unit">
                    <span class="time-value" id="children-m">0</span>
                    <span class="time-label">Phút</span>
                </div>
                <div class="time-unit">
                    <span class="time-value" id="children-s">0</span>
                    <span class="time-label">Giây</span>
                </div>
            </div>
            
            <div class="box-date-info">Ngày diễn ra (dương lịch): Thứ 2, 01/06/2026</div>
            <a href="#" class="box-link">Tìm hiểu về ngày quốc tế thiếu nhi</a>
        </div>

        <!-- 14. Ngày Thầy Thuốc -->
        <div class="countdown-box">
            <div class="box-title">14. Ngày thầy thuốc Việt Nam</div>
            <div class="box-subtitle">Còn <span id="doctor-days"></span> ngày nữa đến ngày thầy thuốc năm 2026</div>
            <div class="box-lunar-date">(Quy đổi thành tháng: <span id="doctor-months"></span>)</div>
            
            <div class="countdown-display">
                <div class="time-unit">
                    <span class="time-value" id="doctor-d">0</span>
                    <span class="time-label">Ngày</span>
                </div>
                <div class="time-unit">
                    <span class="time-value" id="doctor-h">0</span>
                    <span class="time-label">Giờ</span>
                </div>
                <div class="time-unit">
                    <span class="time-value" id="doctor-m">0</span>
                    <span class="time-label">Phút</span>
                </div>
                <div class="time-unit">
                    <span class="time-value" id="doctor-s">0</span>
                    <span class="time-label">Giây</span>
                </div>
            </div>
            
            <div class="box-date-info">Ngày diễn ra (dương lịch): Thứ 6, 27/02/2026</div>
            <a href="#" class="box-link">Tìm hiểu về ngày thầy thuốc Việt Nam</a>
        </div>
    </div>

    <script>
        function updateCountdown(targetDate, prefix) {
            const now = new Date().getTime();
            const distance = targetDate - now;

            if (distance < 0) {
                document.getElementById(prefix + '-d').textContent = '0';
                document.getElementById(prefix + '-h').textContent = '0';
                document.getElementById(prefix + '-m').textContent = '0';
                document.getElementById(prefix + '-s').textContent = '0';
                document.getElementById(prefix + '-days').textContent = '0';
                document.getElementById(prefix + '-months').textContent = '0 tháng 0 ngày';
                return;
            }

            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            const months = Math.floor(days / 30);
            const remainingDays = days % 30;

            document.getElementById(prefix + '-d').textContent = days;
            document.getElementById(prefix + '-h').textContent = hours;
            document.getElementById(prefix + '-m').textContent = minutes;
            document.getElementById(prefix + '-s').textContent = seconds;
            document.getElementById(prefix + '-days').textContent = days;
            document.getElementById(prefix + '-months').textContent = months + ' tháng ' + remainingDays + ' ngày';
        }

        // Set target dates
        const dates = {
            tet: new Date('2026-02-17T00:00:00').getTime(),
            newyear: new Date('2026-01-01T00:00:00').getTime(),
            christmas: new Date('2025-12-25T00:00:00').getTime(),
            liberation: new Date('2026-04-30T00:00:00').getTime(),
            women: new Date('2026-03-08T00:00:00').getTime(),
            teacher: new Date('2026-11-20T00:00:00').getTime(),
            vnwomen: new Date('2026-10-20T00:00:00').getTime(),
            midautumn: new Date('2026-09-25T00:00:00').getTime(),
            buddha: new Date('2026-05-31T00:00:00').getTime(),
            vulan: new Date('2026-08-27T00:00:00').getTime(),
            national: new Date('2026-09-02T00:00:00').getTime(),
            valentine: new Date('2026-02-14T00:00:00').getTime(),
            children: new Date('2026-06-01T00:00:00').getTime(),
            doctor: new Date('2026-02-27T00:00:00').getTime()
        };

        // Update all countdowns every second
        setInterval(() => {
            for (const [key, date] of Object.entries(dates)) {
                updateCountdown(date, key);
            }
        }, 1000);

        // Initial update
        for (const [key, date] of Object.entries(dates)) {
            updateCountdown(date, key);
        }
    </script>
</body>
</html>
