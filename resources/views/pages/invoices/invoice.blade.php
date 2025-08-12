<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tailor Shop Invoice</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KyZXEJp3eWvUdfbAtYgX1Lu0/5pK2vA5NdrX3aReXDhqxfzZr+hx9ZZhnmLxJzq6" crossorigin="anonymous">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }
        .invoice-container {
            background: #ffffff;
            padding: 20px 30px;
            border-radius: 8px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
            margin: 20px auto;
        }
        .invoice-header {
            display: flex;
            justify-content: space-between;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .invoice-header .logo {
            max-width: 150px;
        }
        .invoice-header .invoice-details {
            text-align: right;
        }
        .invoice-header h4 {
            margin: 0;
        }
        .section-title {
            font-size: 1.2rem;
            margin-bottom: 10px;
            font-weight: bold;
            color: #333;
        }
        .table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }
        .table th {
            background-color: #f1f1f1;
        }
        .total-section {
            margin-top: 20px;
        }
        .total-section .row {
            display: flex;
            justify-content: space-between;
        }
        .total-section .row div {
            flex: 1;
            margin: 5px;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 0.9em;
            color: #666;
        }

        .highlight {
            color: #007bff;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="invoice-container">

            <div class="invoice-header">
                <div>
                    <h4 class="mt-2">{{ $tailor->FirstName }} {{ $tailor->LastName }}</h4>
                    <p>{{ $tailor->Street }}, {{ $tailor->City }}, {{ $tailor->State }}</p>
                    <p>Email: {{ $tailor->email }}</p>
                    <p>Phone: {{ $tailor->Phone_number }}</p>
                </div>
                <div class="invoice-details">
                    <h4>Invoice</h4>
                    <p><strong>Invoice No:</strong> {{ $invoice->id }}</p>
                    <p><strong>Date:</strong> {{ $invoice->created_at->format('d-M-Y') }}</p>
                </div>
            </div>


            <div class="row">
                <div class="col-md-6">
                    <h5 class="section-title">Customer Information</h5>
                    <p><strong>Name:</strong> {{ $customer->FirstName }} {{ $customer->LastName }}</p>
                    <p><strong>Email:</strong> {{ $customer->email }}</p>
                    <p><strong>Phone:</strong> {{ $customer->Phone_number }}</p>
                    <p><strong>Address:</strong> {{ $customer->Street }}, {{ $customer->City }}, {{ $customer->State }}</p>
                </div>
            </div>


            <table class="table">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Quantity</th>
                        <th>Unit Price</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($invoiceItems as $item)
                    <tr>
                        <td>{{ $item->item_name }}</td>
                        <td>{{ $item->item_quantity }}</td>
                        <td>LKR {{ number_format($item->item_price, 2) }}</td>
                        <td>LKR {{ number_format($item->item_total, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>


            <div class="total-section">
                <div class="row">
                    <div>
                        <p><strong>Discount:</strong> {{ $invoice->discount }}%</p>
                        <p><strong>Tax:</strong> {{ $invoice->tax }}%</p>
                    </div>
                    <div>
                        <h4><strong>Total:</strong> LKR {{ number_format($invoice->total_amount, 2) }}</h4>
                    </div>
                </div>
            </div>


            <div class="footer">
                <p>Thank you for choosing <span class="highlight">EASYLIFE SOLUTION</span> for your tailoring needs!</p>
                <p>For any questions, contact us at <strong>support@easylifesolutions.com</strong></p>
            </div>
        </div>
    </div>
</body>
</html>
