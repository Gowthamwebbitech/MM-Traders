<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8" />
		<title>Order Invoice</title>

		<style>
            body{
                font-family: "Roboto", sans-serif;
            }
		    p{
                margin-bottom:0px;
                padding-bottom:0px
            }
		  table{
                border-spacing: 0;
            }
            table td, table th, p{
                font-size: 12px !important;
                line-height: 20px;
            }
            .client_address p
            {
                line-height: 10px;
            }

            .table-no-border{
                width: 100%;
            }
            .table-no-border .width-50{
                width: 50%;
            }
            .table-no-border .width-70{
                width: 70%;
                text-align: left;
            }
            .table-no-border .width-30{
                width: 30%;
            }
            .margin-top{
                margin-top: 20px;
            }
            .product-table{
                margin-top: 20px;
                width: 100%;
                border: 1px solid #ddd;
                border-right:none;
            }
            .product-table thead{
                    border-radius:5px 5px 0px 0px;
            }
            .product-table thead th{
                background-color: #00AFF0;
                color: white;
                padding: 5px;
                text-align: left;
                padding: 5px 10px;

            }
            .width-3{
                width: 3%;
            }
            .width-5{
                width: 5%;
            }
            .width-10{
                width: 10%;
            }
            .width-20{
                width: 20%;
            }
            .width-30{
                width: 30%;
            }
            .width-50{
                width: 50%;
            }
            .width-25{
                width: 25%;
            }
            .width-70{
                width: 70%;
                text-align: right;
            }
            .width-60{
                width: 60%;

            }
            .width-40{
                width: 40%;

            }
            .product-table tbody td{
                background-color: #fff;
                color: black;
                padding: 5px 10px;

            }
            .product-table td:last-child, .product-table th:last-child{
                text-align: right;
            }
            .product-table tfoot td{
                color: black;
                padding: 5px 15px;
            }
            .footer-div{
                background-color: #F1F5F9;
                margin-top: 100px;
                padding: 3px 10px;
            }
            .new1 {
            border: 1px dashed #222;
            margin: 20px 0 0 0;

            }
            .fnt-we-300{
                font-weight: 300 !important;
            }
            .fnt-we-400{
                font-weight: 400 !important;
            }
            .fnt-we-500{
                font-weight: 500 !important;
            }
            .fnt-we-600{
                font-weight: 600 !important;
            }
            .fnt-16{
                font-size: 16px !important;
            }
            .fnt-17{
                font-size: 17px !important;
            }
            .fnt-18{
                font-size: 18px !important;
            }
            .marg-both-10{
            margin: 10px 0 !important;
                        }
                        .marg-both-20{
            margin: 20px 0 !important;
                        }
                        .marg-both-30{
            margin: 30px 0 !important;
                        }
                        .marg-both-40{
            margin: 40px 0 !important;
                        }
            .sales-invoice {
            background: #111111;
            padding: 7px 10px;
            font-size: 14px;
            color: #fff;
            border-radius: 8px;
            display: inline-block;
        }
		</style>
	</head>

	<body>


<table class="table-no-border">
    <tr>
        <td class="width-60" style="border:none">

        <img src="{{ asset('assets/images/logo.png') }}" alt="Logo" style="width: 200px;">

        </td>
        <td class="width-30" style="text-align: right; border: none;">
            <div class="sales-invoice">
                INVOICE
            </div>
        </td>
    </tr>
</table>


<div class="margin-top">
    <table class="table-no-border">
        <tr>
            <td class="width-40" style="border:none">
                <div><strong style="font-size: 14px;">Purchase From:</strong></div>

                <p class="contact_box_text">
                    <strong>BLENDE OFFICE</strong><br>
                    Nammaworqplayz,<br>
                    126, Poonamallee High Road,<br>
                    Varalakshmi Nagar, Maduravoyal,<br>
                    Chennai – 600095,<br>
                    Tamil Nadu, India<br>
                <b class="cs-primary_color cs-semi_bold ">Phone : +91 7200456098</b></p>
            </td>
            <td class="width-40 client_address" style="border:none">
                <div><strong style="font-size: 14px;">Shipping address:</strong></div>
                <p class="cs-mt12 cs-primary_color">
                    <b>{{ $shipping_address->shipping_name }}</b><br><br>
                    {{ $shipping_address->shipping_address }}<br><br>
                    {{ $shipping_address->city }},&nbsp;{{ $shipping_address->state }} - {{ $shipping_address->pincode }}</p>
                    <b>Email&nbsp;&nbsp;</b>: {{ $shipping_address->shipping_email }} <br>
                    <b>Phone&nbsp;</b>: {{ $shipping_address->shipping_phone }}
            </td>
            <td class="width-20" style="border:none">
                <p>Invoice No: <strong>{{ $invoiceNumber }}</strong></p>
                <p>Date: <strong>{{ date('d-m-Y', strtotime($order->created_at)) }}</strong></p>
            </td>
        </tr>
    </table>
</div>






<div>

    <table class="product-table">
        <thead>
            <tr>
                <th class="width-3" style="border-bottom: 1px solid #00AFF0;text-align: center;">
                    <strong>S.No</strong>
                </th>
                 <th class="width-40" style="border-bottom: 1px solid #00AFF0;text-align: center;">
                    <strong>Product</strong>
                </th>
                <th class="width-40" style="border-bottom: 1px solid #00AFF0;text-align: center;">
                    <strong>Payment Method</strong>
                </th>
                <th class="width-20" style="border-bottom: 1px solid #00AFF0;text-align: center;">
                    <strong>Rate</strong>
                </th>
                <th class="width-20" style="border-bottom: 1px solid #00AFF0;text-align: center;">
                    <strong>Qty</strong>
                </th>
                <th class="width-20" style="border-bottom: 1px solid #00AFF0;text-align: right;">
                    <strong>Total</strong>
                </th>
            </tr>
        </thead>

        <tbody>
            @if($order_details)
            @php
                $total = 0;
            @endphp

            @foreach($order_details as $key => $item)
                @php
                    $product = $item->product; // use relationship (eager loaded)
                    $discountAmount = ($item->OrderProductDetail->price * ($product->discount ?? 0)) / 100;
                    $price = $item->OrderProductDetail->price - $discountAmount;
                    $rowTotal = round($price * $item->quantity);
                    $total   += round($rowTotal);
                @endphp

                <tr>
                    <td class="width-3" style="border: 1px solid #ddd; border-top:none; border-left:none; text-align: center;">
                        {{ $key+1 }}
                    </td>
                    <td class="width-30" style="border: 1px solid #ddd; border-top:none; border-left:none; text-align: center;">
                        {{ $item->productname }}
                    </td>
                    <td class="width-30" style="border: 1px solid #ddd; border-top:none; border-left:none; text-align: center;">
                        {{ $order->payment_method ?? '-' }}
                    </td>
                    <td class="width-15" style="border: 1px solid #ddd; border-top:none; border-left:none; text-align: center;">
                        {{ number_format($price, 2) }}
                    </td>
                    <td class="width-15" style="border: 1px solid #ddd; border-top:none; border-left:none; text-align: center;">
                        {{ $item->quantity }}
                    </td>
                    <td class="width-15" style="border: 1px solid #ddd; border-top:none; border-left:none; text-align: right;">
                        {{ number_format($rowTotal, 2) }}
                    </td>
                </tr>
            @endforeach

            @endif

        </tbody>

        <tbody>
            <tr>
                <td  colspan="2" style="border: 1px solid #ddd;border-top:none; border-left:none; border-bottom:none;text-align:center;">

                </td>
                <td  colspan="2" style="border: 1px solid #ddd;border-top:none; border-left:none; border-bottom:none;text-align: center; padding:0px">
                  Sub Total
                </td>

                <td style="border: 1px solid #ddd; border-top:none; border-left:none;text-align: right; border-bottom:none;">{{ number_format($total, 2) }}</td>
            </tr>

        </tbody>
        <tbody>
            <tr>
                <td  colspan="2" style="border: 1px solid #ddd;border-top:none; border-left:none; border-bottom:none;text-align:center;">

                </td>
                {{--<td  colspan="2" style="border: 1px solid #ddd;border-top:1px solid #ddd; border-left:none; border-bottom:none;text-align: center; padding:0px">
                 GST Charge(+)
                </td>
                <td style="border: 1px solid #ddd; border-top:1px solid #ddd; border-left:none;text-align: right; border-bottom:none;">{{ number_format($total_gst, 2) }}</td>--}}
            </tr>

        </tbody>
        <tbody>
            <tr>
                <td  colspan="2" style="border: 1px solid #ddd;border-top:none; border-left:none; border-bottom:none;text-align:center;">

                </td>
                <td  colspan="2" style="border: 1px solid #ddd;border-top:1px solid #ddd; border-left:none; border-bottom:none;text-align: center; padding:0px">
                 Coupon Discount(-)
                </td>
                <td style="border: 1px solid #ddd; border-top:1px solid #ddd; border-left:none;text-align: right; border-bottom:none;">{{ $order->coupon_discount ?? '-' }}</td>
            </tr>

        </tbody><tbody>
            <tr>
                <td  colspan="2" style="border: 1px solid #ddd;border-top:none; border-left:none; border-bottom:none;text-align:center;">

                </td>
                <td  colspan="2" style="border: 1px solid #ddd;border-top:1px solid #ddd; border-left:none; border-bottom:none;text-align: center; padding:0px">
                Total Amount
                </td>
                <?php
                    // dd(str_replace(',','',$order->coupon_discount));
                    $coupon_dis = str_replace(',','',$order->coupon_discount);
                ?>
                @php $total_amount = $total - $coupon_dis; @endphp
                <td style="border: 1px solid #ddd; border-top:1px solid #ddd; border-left:none;text-align: right; border-bottom:none;">{{ number_format($total_amount,2) }}</td>
            </tr>

        </tbody>

    </table>
</div>


<div class="margin-top">
    <table class="table-no-border">
        <tr>
            <td class="width-50" style="border:none; text-align: right;">
                <img src="{{ asset('assets/images/logo.png') }}" alt="Logo" style="width: 200px;">
                <p class="cs-mb20"><b class="cs-primary_color cs-semi_bold " style="text-align: right;">Authorized Signatory</b>
                </p>
            </td>

        </tr>
    </table>
</div>



</div>

</body>
</html>
