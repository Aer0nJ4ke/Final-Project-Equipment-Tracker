<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>E-Tracker Employee QR Code</title>
</head>
<body style="margin: 0; padding: 30px; background-color: #f3f4f6; font-family: Arial, sans-serif;">

    <div style="max-width: 500px; margin: auto; background: white; border-radius: 12px; overflow: hidden;">

        <div style="background: #173b68; color: white; text-align: center; padding: 25px;">
            <h2 style="margin: 0;">E-TRACKER</h2>
            <p style="margin: 8px 0 0;">EMPLOYEE IDENTIFICATION</p>
        </div>

        <div style="padding: 25px; text-align: center;">

            <h2 style="color: #173b68;">
                {{ $employeeName }}
            </h2>
        <p style="color: #173b68; font-weight: bold; font-size: 14px;">
            Employee ID: {{ $employeeId }}
</p>

            <div style="text-align: left; margin: 20px auto; max-width: 300px; color: #444;">

    <p>
        <strong>Department:</strong> {{ $department }}
    </p>

    <p>
        <strong>Position:</strong> {{ $position }}
    </p>

    <p>
        <strong>Authority Level:</strong> {{ $authorityLevel }}
    </p>

</div>

            <p style="color: #666;">
                Your employee account has been registered successfully.
            </p>

            <div style="margin: 25px auto; padding: 15px; border: 1px solid #ddd; border-radius: 10px; width: 200px;">
                <img
                    src="{{ $message->embed(storage_path('app/public/' . $qrCodePath)) }}"
                    alt="Employee QR Code"
                    width="200"
                    height="200"
                    style="display: block; margin: auto; width: 200px; height: 200px;"
                >
            </div>

            <p style="color: #555;">
                This is your unique employee QR code.
            </p>

            <p style="color: #555;">
                Please save this QR code. You will need it
                when verifying your identity during equipment borrowing.
            </p>

        </div>

        <div style="background: #f8fafc; padding: 18px; text-align: center; color: #777; font-size: 12px;">
            E-Tracker Administration<br>
            Equipment Tracking System
        </div>

    </div>

</body>
</html>