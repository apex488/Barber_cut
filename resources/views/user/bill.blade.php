



<h1 style="text-align:center;">{{$title}}</h1>

    <h2 style="text-align:center;">{{ $result->user->name}}</h2>

    <table width="100%" cellpadding="6" cellspacing="0" style="border-collapse: collapse; margin-top: 10px;">
        <thead>
            <tr style="background-color: #f0f0f0;">
                <th style="border: 1px solid #000; text-align: left;">Service</th>
                <th style="border: 1px solid #000; text-align: right;">Price (Rs)</th>
            </tr>
        </thead>
        <tbody>
                <tr>
                    <td style="border: 1px solid #000;">{{ $result->deal->deal_name}}</td>
                    <td style="border: 1px solid #000; text-align: right;">{{ $result->totalamount}}</td>
                </tr>
        </tbody>
    </table>
    <p style="text-align:right;">Date:{{$date}}</p>
    <p style="text-align: right; font-weight: bold;">Total Amount: Rs {{ $result->totalamount     }}</p>

    <hr style="margin: 20px 0;">
