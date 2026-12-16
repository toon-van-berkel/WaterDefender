<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>WaterDefender Donation Receipt</title>

    <style>
        @page {
            margin: 0;
        }

        body {
            margin: 0;
            font-family:
                DejaVu Sans,
                sans-serif;
            font-size: 12px;
            color: #00364a;
        }

        .header {
            background: #032433;
            color: #ffffff;
            padding: 28px 42px;
        }

        .brand {
            font-size: 24px;
            font-weight: bold;
        }

        .content {
            padding: 40px 42px;
        }

        .heading {
            text-align: center;
            margin-bottom: 32px;
        }

        .heart {
            color: #00bfd5;
            font-size: 48px;
        }

        h1 {
            font-size: 28px;
            margin: 16px 0 8px;
        }

        .amount {
            font-size: 42px;
            font-weight: bold;
            margin: 12px 0;
        }

        .status {
            color: #16805b;
            font-weight: bold;
        }

        .details {
            width: 100%;
            border-collapse: collapse;
            margin: 24px 0;
            border-top: 1px solid #dce5e9;
            border-bottom: 1px solid #dce5e9;
        }

        .details th,
        .details td {
            padding: 12px 0;
            vertical-align: top;
        }

        .details th {
            text-align: left;
            font-weight: normal;
            color: #526875;
            width: 40%;
        }

        .details td {
            text-align: right;
            font-weight: bold;
            overflow-wrap: break-word;
        }

        .thank-you {
            text-align: center;
            margin: 36px 0;
            line-height: 1.8;
        }

        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #032433;
            color: #ffffff;
            text-align: center;
            padding: 22px;
            font-size: 11px;
        }
    </style>
</head>

<body>
    <header class="header">
        <img src="{{ $logo }}" alt="WaterDefender" width="150" height="55" />
    </header>

    <main class="content">
        <section class="heading">
            <div class="heart">♥</div>

            <h1>Donation receipt</h1>

            <p>
                {{
                    $isMonthly
                        ? 'Monthly donation received'
                        : 'One-time donation received'
                }}
            </p>

            <div class="amount">€{{ number_format((float) $donation->amount, 2) }}</div>

            <p class="status">Payment successful</p>
        </section>

        <table class="details">
            @if (filled($donorName))
                <tr>
                    <th scope="row">Donor</th>
                    <td>{{ $donorName }}</td>
                </tr>
            @endif

            @if (filled($donation->donor_email))
                <tr>
                    <th scope="row">Email</th>
                    <td>{{ $donation->donor_email }}</td>
                </tr>
            @endif

            <tr>
                <th scope="row">Recorded date</th>
                <td>{{ $donation->created_at?->format('d F Y') }}</td>
            </tr>

            <tr>
                <th scope="row">Donation reference</th>
                <td>{{ $donation->id }}</td>
            </tr>

            <tr>
                <th scope="row">Donation type</th>
                <td>{{ $donation->donationTypeLabel() }}</td>
            </tr>

            @if (filled($donation->payment_method))
                <tr>
                    <th scope="row">Payment method</th>
                    <td>{{ $donation->paymentMethodLabel() }}</td>
                </tr>
            @endif

            <tr>
                <th scope="row">Current payment status</th>
                <td>{{ $paymentStatus }}</td>
            </tr>
        </table>

        <section class="thank-you">
            @if ($isMonthly)
                <h2>Thank you for your continued support!</h2>
                <p>Your recurring contribution helps us continue protecting our waters.</p>
            @else
                <h2>Thank you for your support!</h2>
                <p>Together, we can make a difference and protect our waters.</p>
            @endif
        </section>
    </main>

    <footer class="footer">waterdefender.eu</footer>
</body>
</html>
