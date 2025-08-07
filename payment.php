<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complete Your Payment - HealthIn Pocket</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

    <style>
        /* ==================================================
           PAYMENT PAGE STYLES
        ================================================== */
        :root {
            --bg: #f7f9fc;
            --text-dark: #1d2a39;
            --text-light: #5a6474;
            --accent-deep: #006d6f;
            --border-color: #d1d5db;
            --white: #ffffff;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg);
            color: var(--text-dark);
            line-height: 1.6;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* --- Header --- */
        .page-header {
            background-color: var(--white);
            padding: 20px 0;
            border-bottom: 1px solid var(--border-color);
            text-align: center;
        }

        .logo {
            font-weight: 700;
            font-size: 24px;
            color: var(--accent-deep);
            text-decoration: none;
        }

        /* --- Main Layout --- */
        .payment-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 3rem;
            padding: 50px 0;
        }

        .section-title {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 25px;
        }

        /* --- Form (Left Column) --- */
        .payment-form .form-group {
            margin-bottom: 20px;
        }

        .payment-form label {
            display: block;
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .payment-form input[type="text"],
        .payment-form input[type="email"],
        .payment-form input[type="tel"] {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-size: 16px;
            font-family: 'Inter', sans-serif;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .payment-form input:focus {
            outline: none;
            border-color: var(--accent-deep);
            box-shadow: 0 0 0 3px rgba(0, 109, 111, 0.1);
        }

        .optional-label {
            color: var(--text-light);
            font-weight: 400;
        }

        /* --- Order Summary (Right Column) --- */
        .order-summary {
            background-color: var(--white);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 30px;
            position: sticky;
            top: 20px;
        }

        .price-breakdown {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .price-breakdown li {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            font-size: 16px;
        }

        .price-breakdown .label {
            color: var(--text-light);
        }

        .price-breakdown .value {
            font-weight: 500;
        }

        .price-breakdown.total-row {
            border-top: 1px solid var(--border-color);
            padding-top: 15px;
            font-weight: 700;
            font-size: 18px;
        }

        #rzp-button1 {
            width: 100%;
            background-color: var(--accent-deep);
            color: var(--white);
            border: none;
            padding: 15px;
            border-radius: 8px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 20px;
            transition: background-color 0.3s ease;
        }

        #rzp-button1:hover {
            background-color: #004d4e;
        }

        .trust-badges {
            text-align: center;
            margin-top: 20px;
        }

        .trust-badges .secure-text {
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            color: var(--text-light);
            margin-bottom: 10px;
        }

        .trust-badges .secure-text i {
            margin-right: 8px;
            color: var(--success-color, #28a745);
        }

        .payment-logos {
            max-width: 250px;
            margin: 0 auto;
            opacity: 0.7;
        }

        /* --- Responsive --- */
        @media (max-width: 900px) {
            .payment-grid {
                grid-template-columns: 1fr;
            }

            .order-summary {
                grid-row: 1;
                /* Move summary to top on mobile */
                position: static;
                margin-bottom: 2rem;
            }
        }




        /* ==================================================
   UPGRADED FORM INPUT STYLES
================================================== */

        /* --- Form Variables (should match your theme) --- */
        :root {
            --text-dark: #1d2a39;
            --text-light: #5a6474;
            --accent-deep: #006d6f;
            --border-color: #d1d5db;
            --white: #ffffff;
            --danger-color: #dc3545;
            /* For validation */
        }

        /* --- Form Sectioning --- */
        .form-section {
            margin-bottom: 40px;
        }

        .form-section__title {
            font-size: 18px;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }

        .form-section__title .step-circle {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            background-color: var(--accent-deep);
            color: var(--white);
            border-radius: 50%;
            font-size: 14px;
            font-weight: 700;
            margin-right: 12px;
        }

        /* --- Individual Form Fields --- */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: 500;
            font-size: 14px;
            color: var(--text-dark);
            margin-bottom: 8px;
        }

        .optional-label {
            color: var(--text-light);
            font-weight: 400;
        }

        .input-with-icon {
            position: relative;
        }

        .input-with-icon i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            /* A neutral icon color */
            transition: color 0.3s ease;
            font-size: 14px;
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px 12px 45px;
            /* Left padding for icon */
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-size: 16px;
            font-family: 'Inter', sans-serif;
            color: var(--text-dark);
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .form-group input::placeholder {
            color: #9ca3af;
        }

        /* --- Interactive States --- */
        .form-group input:focus {
            outline: none;
            border-color: var(--accent-deep);
            box-shadow: 0 0 0 3px rgba(0, 109, 111, 0.15);
        }

        .form-group input:focus+i {
            color: var(--accent-deep);
        }

        /* --- Basic Validation Styling --- */
        /* Modern browsers will add this class automatically if 'required' is not met */
        .form-group input:invalid {
            /* Optional: Uncomment to show red border on invalid fields */
            /* border-color: var(--danger-color); */
        }
    </style>
</head>

<body>

    <header class="page-header">
        <a href="/" class="logo">HealthIn Pocket</a>
    </header>

    <main class="container">
        <div class="payment-grid">

            <div class="payment-details">
                <h2 class="section-title">Your Details</h2>
                <form id="checkout-form">
                    <div class="form-group">
                        <label for="fullName">Full Name</label>
                        <input type="text" id="fullName" name="fullName" placeholder="Dr. Jane Doe" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" placeholder="jane.doe@clinic.com" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" placeholder="9876543210" required>
                    </div>
                    <div class="form-group">
                        <label for="clinicName">Clinic / Hospital Name</label>
                        <input type="text" id="clinicName" name="clinicName" placeholder="The Good Health Clinic" required>
                    </div>
                    <div class="form-group">
                        <label for="address">Full Clinic Address</label>
                        <input type="text" id="address" name="address" placeholder="123 Health St, Medical City, State 12345" required>
                    </div>
                    <div class="form-group">
                        <label for="gstNumber">GST Number <span class="optional-label">(Optional)</span></label>
                        <input type="text" id="gstNumber" name="gstNumber" placeholder="29ABCDE1234F1Z5">
                    </div>
                </form>
            </div>

            <div class="order-summary">
                <h2 class="section-title">Order Summary</h2>
                <ul class="price-breakdown">
                    <li>
                        <span class="label">Annual Visibility Package</span>
                        <span class="value">₹66,000.00</span>
                    </li>
                    <li>
                        <span class="label">GST (18%)</span>
                        <span class="value">₹11,880.00</span>
                    </li>
                    <li class="total-row">
                        <span class="label">Total Amount</span>
                        <span class="value">₹77,880.00</span>
                    </li>
                </ul>

                <button id="rzp-button1">Pay ₹77,880 Securely</button>

                <div class="trust-badges">
                    <div class="secure-text">
                        <i class="fa-solid fa-lock"></i> Secure Payments by Razorpay
                    </div>
                    <img src="https://cdn.razorpay.com/static/assets/payment_methods/standard_checkout_all_logo.png" alt="Accepted Payment Methods" class="payment-logos">
                </div>
            </div>

        </div>
    </main>

   <script>
    document.getElementById('rzp-button1').onclick = async function(e) {
        e.preventDefault();

        // Get the form data to send to the server
        const form = document.getElementById('checkout-form');
        const formData = new FormData(form);

        // --- Step 1: CREATE ORDER ---
        // Call your server to create a secure order.
        let orderData;
        try {
            const response = await fetch('create-order.php', {
                method: 'POST',
                body: formData
            });


          

            if (!response.ok) {
                // If the server returns an error (like 500), this will catch it
                throw new Error('Server error while creating order.');
            }

            orderData = await response.json();

            // Check for a specific error message from your PHP script
            if (orderData.error) {
                alert('Server Error: ' + orderData.error);
                return;
            }

        } catch (error) {
            console.error('Error creating order:', error);
            alert('Could not connect to the server to create your order. Please try again.');
            return;
        }


        // --- Step 2: OPEN RAZORPAY CHECKOUT ---
        // Use the data returned from your server (including the order_id)
        var options = {
            "key": orderData.razorpay_key, // Your public Key ID from the server
            "amount": orderData.amount,    // Amount from the server
            "currency": "INR",
            "name": orderData.name,
            "description": orderData.description,
            "image": "https://example.com/your_logo.png", // Your logo URL
            "order_id": orderData.order_id, // **This is the crucial part**
            
            "handler": async function (response) {
                // --- Step 3: VERIFY PAYMENT ---
                // This function is called after a successful payment.
                // Send the payment details back to your server for verification.
                const verificationData = new FormData();
                verificationData.append('razorpay_payment_id', response.razorpay_payment_id);
                verificationData.append('razorpay_order_id', response.razorpay_order_id);
                verificationData.append('razorpay_signature', response.razorpay_signature);

                try {
                    const verifyResponse = await fetch('verify-payment.php', {
                        method: 'POST',
                        body: verificationData
                    });

                    const verificationResult = await verifyResponse.json();

                    if (verificationResult.status === 'success') {
                        // Payment is successful and verified!
                        alert("Payment successful and verified!");
                        // Redirect to a "Thank You" page
                        // window.location.href = 'thank-you.php?order=' + verificationResult.order_id;
                    } else {
                        // Verification failed on the server
                        alert("Payment verification failed. Please contact support. " + (verificationResult.message || ''));
                    }

                } catch (error) {
                    console.error('Error verifying payment:', error);
                    alert('Could not verify your payment. Please contact support for assistance.');
                }
            },
            "prefill": orderData.prefill,
            "theme": {
                "color": "#006d6f" 
            }
        };
        
        var rzp1 = new Razorpay(options);

        rzp1.on('payment.failed', function (response) {
            // This is called when a payment fails on Razorpay's end
            alert("Payment failed. Please try again or use a different payment method.");
            console.error("Razorpay Error:", response.error);
        });

        rzp1.open();
    }
</script>
</body>

</html>