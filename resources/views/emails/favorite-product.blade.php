<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Favorite Product</title>
</head>

<body style="
    margin:0;
    padding:0;
    background-color:#f4f6f8;
    font-family:Arial, Helvetica, sans-serif;
    color:#1f2937;
">

<table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f4f6f8;">
    <tr>
        <td align="center" style="padding:40px 15px;">


        <!-- Main Container -->
        <table
            width="100%"
            cellpadding="0"
            cellspacing="0"
            border="0"
            style="
                max-width:700px;
                background-color:#ffffff;
                border-radius:14px;
                overflow:hidden;
            "
        >

            <!-- Header -->
            <tr>
                <td style="
                    background-color:#111827;
                    padding:30px;
                    text-align:center;
                ">
                    <h1 style="
                        margin:0;
                        color:#ffffff;
                        font-size:28px;
                        line-height:1.3;
                    ">
                        Added to Favorites ❤️
                    </h1>

                    <p style="
                        margin:10px 0 0;
                        color:#d1d5db;
                        font-size:15px;
                    ">
                        Thanks for saving a product you love.
                    </p>
                </td>
            </tr>

            <!-- Content -->
            <tr>
                <td style="padding:35px 30px;">

                    <h2 style="
                        margin:0 0 8px;
                        font-size:22px;
                        color:#111827;
                    ">
                        Hi {{ $user->name }},
                    </h2>

                    <p style="
                        margin:0 0 25px;
                        font-size:15px;
                        line-height:1.6;
                        color:#6b7280;
                    ">
                        You successfully added this product to your favorites:
                    </p>


                    <!-- Main Product Card -->
                    <table
                        width="100%"
                        cellpadding="0"
                        cellspacing="0"
                        border="0"
                        style="
                            border:1px solid #e5e7eb;
                            border-radius:12px;
                            overflow:hidden;
                        "
                    >
                        <tr>

                            @if($product->image)
                                <td
                                    width="220"
                                    valign="top"
                                    style="
                                        background-color:#f9fafb;
                                        padding:15px;
                                        text-align:center;
                                    "
                                >
                                    <img
                                        src="{{ $product->image }}"
                                        alt="{{ $product->name }}"
                                        width="190"
                                        style="
                                            display:block;
                                            width:190px;
                                            max-width:100%;
                                            height:auto;
                                            margin:0 auto;
                                            border-radius:10px;
                                        "
                                    >
                                </td>
                            @endif

                            <td
                                valign="top"
                                style="padding:25px;"
                            >
                                <h3 style="
                                    margin:0 0 12px;
                                    font-size:21px;
                                    color:#111827;
                                ">
                                    {{ $product->name }}
                                </h3>

                                <p style="
                                    margin:0 0 18px;
                                    font-size:14px;
                                    line-height:1.7;
                                    color:#6b7280;
                                ">
                                    {{ $product->description }}
                                </p>

                                <div style="
                                    font-size:22px;
                                    font-weight:bold;
                                    color:#16a34a;
                                ">
                                    ${{ number_format($product->price, 2) }}
                                </div>
                            </td>

                        </tr>
                    </table>


                    @if($similarProducts->count())

                        <!-- Similar Products Title -->
                        <div style="margin-top:40px;">

                            <h2 style="
                                margin:0;
                                font-size:21px;
                                color:#111827;
                            ">
                                You May Also Like
                            </h2>

                            <p style="
                                margin:8px 0 22px;
                                font-size:14px;
                                color:#6b7280;
                            ">
                                Other products from the same category.
                            </p>

                        </div>


                        <!-- Similar Products -->
                        <table
                            width="100%"
                            cellpadding="0"
                            cellspacing="0"
                            border="0"
                        >

                            @foreach($similarProducts->chunk(2) as $row)

                                <tr>

                                    @foreach($row as $similarProduct)

                                        <td
                                            width="50%"
                                            valign="top"
                                            style="padding:7px;"
                                        >

                                            <table
                                                width="100%"
                                                cellpadding="0"
                                                cellspacing="0"
                                                border="0"
                                                style="
                                                    border:1px solid #e5e7eb;
                                                    border-radius:10px;
                                                    overflow:hidden;
                                                    background-color:#ffffff;
                                                "
                                            >

                                                @if($similarProduct->image)
                                                    <tr>
                                                        <td style="
                                                            background-color:#f9fafb;
                                                            padding:10px;
                                                            text-align:center;
                                                        ">
                                                            <img
                                                                src="{{ $similarProduct->image }}"
                                                                alt="{{ $similarProduct->name }}"
                                                                width="150"
                                                                style="
                                                                    display:block;
                                                                    width:150px;
                                                                    max-width:100%;
                                                                    height:auto;
                                                                    margin:0 auto;
                                                                    border-radius:8px;
                                                                "
                                                            >
                                                        </td>
                                                    </tr>
                                                @endif

                                                <tr>
                                                    <td style="padding:15px;">

                                                        <a style="
                                                            margin:0 0 8px;
                                                            font-size:16px;
                                                            line-height:1.4;
                                                            color:#111827;
                                                        "
                                                          href="{{ route('products.show', $similarProduct->id) }}"
                                                        >
                                                            {{ $similarProduct->name }}
</a>

                                                        <div style="
                                                            font-size:17px;
                                                            font-weight:bold;
                                                            color:#16a34a;
                                                        ">
                                                            ${{ number_format($similarProduct->price, 2) }}
                                                        </div>

                                                    </td>
                                                </tr>

                                            </table>

                                        </td>

                                    @endforeach

                                    @if($row->count() === 1)
                                        <td width="50%"></td>
                                    @endif

                                </tr>

                            @endforeach

                        </table>

                    @endif

                </td>
            </tr>


            <!-- Footer -->
            <tr>
                <td style="
                    background-color:#f9fafb;
                    padding:25px 30px;
                    text-align:center;
                    border-top:1px solid #e5e7eb;
                ">

                    <p style="
                        margin:0;
                        font-size:14px;
                        color:#6b7280;
                    ">
                        Thanks for shopping with us ❤️
                    </p>

                    <p style="
                        margin:8px 0 0;
                        font-size:12px;
                        color:#9ca3af;
                    ">
                        This email was sent because you added a product to your favorites.
                    </p>

                </td>
            </tr>

        </table>

    </td>
</tr>


</table>

</body>
</html>
