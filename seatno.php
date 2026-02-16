<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Seat Selection Test | CrimsonGate</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #050505;
            --crimson: #ff2e2e;
            --vip: #ffd700;
            --available: #1a1a1a;
            --text-dim: #666;
            --seat-size: 42px;
        }

        body {
            background-color: var(--bg);
            color: white;
            font-family: 'Outfit', sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 40px 20px 150px 20px;
            margin: 0;
        }

        /* Theater Stage Visual */
        .stage-container {
            width: 100%;
            max-width: 600px;
            text-align: center;
            margin-bottom: 60px;
        }
        .stage-glow {
            height: 4px;
            background: white;
            box-shadow: 0 10px 40px var(--crimson), 0 0 20px white;
            border-radius: 50%;
        }

        /* 200 Seat Grid (10 Columns) */
        .seat-map {
            display: grid;
            grid-template-columns: repeat(10, 1fr);
            gap: 15px;
            padding: 20px;
        }

        .seat-map input { display: none; }

        .seat {
            width: var(--seat-size);
            height: var(--seat-size);
            background: var(--available);
            border-radius: 10px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 700;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 1px solid rgba(255,255,255,0.05);
            border-bottom: 4px solid rgba(0,0,0,0.5);
            color: #555;
        }

        /* VIP Row Styling (Gold) */
        .seat.vip-row {
            border: 1px solid rgba(255, 215, 0, 0.2);
            color: var(--vip);
        }

        .seat:hover {
            transform: translateY(-5px);
            background: #333;
            color: white;
        }

        /* Selected State */
        input:checked + .seat {
            background: var(--crimson) !important;
            color: white !important;
            box-shadow: 0 0 20px var(--crimson);
            border-color: white;
            border-bottom-width: 2px;
            transform: scale(1.1);
        }

        /* Legend */
        .legend {
            display: flex;
            gap: 30px;
            margin-bottom: 40px;
            background: rgba(255,255,255,0.03);
            padding: 15px 40px;
            border-radius: 50px;
            font-size: 0.85rem;
        }
        .legend-item { display: flex; align-items: center; gap: 10px; }
        .dot { width: 14px; height: 14px; border-radius: 4px; }

        /* Bottom Payment Bar */
        .payment-bar {
    position: fixed;
    bottom: 0;
    left: 0; /* Ensure it starts from the very left */
    width: 100%;
    background: rgba(10, 10, 10, 0.95);
    backdrop-filter: blur(20px);
    padding: 20px 60px; /* Vertical and Horizontal padding */
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-top: 1px solid rgba(255,255,255,0.1);
    box-sizing: border-box; /* Crucial for width calculation */
    z-index: 9999; /* Ensures it stays on top of everything */
}

        .total-text h4 { margin: 0; color: var(--text-dim); font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px; }
        .total-text p { margin: 5px 0 0 0; font-size: 2rem; font-weight: 900; }

        .proceed-btn {
            background-position: center;
            background: var(--crimson);
            color: white;
            border: none;
            padding: 18px 60px;
            border-radius: 15px;
            font-weight: 900;
            font-size: 1rem;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 10px 25px rgba(255, 46, 46, 0.3);
        }

        .proceed-btn:hover {
            background: white;
            color: black;
            transform: translateY(-3px);
        }
    </style>
</head>
<body>

    <div class="stage-container">
        <div class="stage-glow"></div>
        <p style="margin-top: 20px; letter-spacing: 10px; color: var(--text-dim); font-size: 0.7rem;">STAGE</p>
    </div>

    <div class="legend">
        <div class="legend-item"><div class="dot" style="border: 1px solid var(--vip);"></div> VIP (₱5k)</div>
        <div class="legend-item"><div class="dot" style="background: var(--available);"></div> Reg (₱2k)</div>
        <div class="legend-item"><div class="dot" style="background: var(--crimson);"></div> Selected</div>
    </div>

    <form action="payment.php" method="POST">
        <div class="seat-map">
            <?php
            $rows = range('A', 'T'); // 20 Rows (A-T)
            foreach ($rows as $r) {
                // First 5 rows (A, B, C, D, E) are VIP
                $isVIP = in_array($r, ['A', 'B', 'C', 'D', 'E']);
                $price = $isVIP ? 5000 : 2000;
                $class = $isVIP ? 'seat vip-row' : 'seat';

                for ($i = 1; $i <= 10; $i++) {
                    $seatID = $r . $i;
                    echo "
                    <label>
                        <input type='checkbox' name='seats[]' value='$seatID' data-price='$price' onclick='calcTotal()'>
                        <span class='$class'>$seatID</span>
                    </label>";
                }
            }
            ?>
        </div>

        <div class="payment-bar">
            <div class="total-text">
                <h4>Total Amount</h4>
                <p id="total-display">₱0</p>
            </div>
            <button type="submit" class="proceed-btn">PROCEED TO PAYMENT</button>
        </div>
    </form>

    <script>
        function calcTotal() {
            let total = 0;
            // Select all checked checkboxes and add their data-price
            document.querySelectorAll('input[type="checkbox"]:checked').forEach(cb => {
                total += parseInt(cb.getAttribute('data-price'));
            });
            // Update the display with formatting
            document.getElementById('total-display').innerText = '₱' + total.toLocaleString();
        }
    </script>

</body>
</html>