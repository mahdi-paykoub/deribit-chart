<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

Route::get('/', function () {

    // $ch = curl_init();
    // curl_setopt($ch, CURLOPT_URL, "https://www.deribit.com/api/v2/public/get_instruments?currency=BTC&kind=option&expired=false");

    // curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    // curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    // curl_setopt($ch, CURLOPT_DNS_SERVERS, "178.22.122.100,185.51.200.2");

    // $data = curl_exec($ch);

    // if (curl_errno($ch)) {
    //     $error_msg = curl_error($ch);
    //     curl_close($ch);
    //     return response()->json(['error' => $error_msg], 500);
    // }

    // curl_close($ch);

    // $json = json_decode($data, true);

    // $options = collect($json['result'])->map(function ($item) {
    //     return [
    //         'instrument_name' => $item['instrument_name'],
    //         'strike' => $item['strike'],
    //         'expiration' => \Carbon\Carbon::createFromTimestampMs($item['expiration_timestamp'])->toDateString(),
    //         'option_type' => $item['option_type'], // call یا put
    //         'last_price' => $item['last_price'] ?? null,
    //     ];
    // });

    // // dd($options);
    // return view('welcome', ['options' => $options]);



    // 1️⃣ گرفتن لیست Optionها
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://www.deribit.com/api/v2/public/get_instruments?currency=BTC&kind=option&expired=false");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    curl_setopt($ch, CURLOPT_DNS_SERVERS, "178.22.122.100,185.51.200.2");

    $data = curl_exec($ch);
    if (curl_errno($ch)) {
        $error_msg = curl_error($ch);
        curl_close($ch);
        return response()->json(['error' => $error_msg], 500);
    }
    curl_close($ch);

    $json = json_decode($data, true);

    // 2️⃣ آماده کردن آرایه اولیه
    $options = collect($json['result'])->map(function ($item) {
        return [
            'instrument_name' => $item['instrument_name'],
            'strike' => $item['strike'],
            'expiration' => Carbon::createFromTimestampMs($item['expiration_timestamp'])->toDateString(),
            'option_type' => $item['option_type'], // call یا put
            'mark_price' => 0, // مقدار اولیه، بعدا از ticker می‌گیریم
        ];
    });

    // 3️⃣ گرفتن mark_price برای هر Option
    $options = $options->map(function ($opt) {
        $tickerUrl = "https://www.deribit.com/api/v2/public/ticker?instrument_name={$opt['instrument_name']}";
        $resp = Http::get($tickerUrl);
        if ($resp->successful() && isset($resp['result']['mark_price'])) {
            $opt['mark_price'] = $resp['result']['mark_price'];
        }
        return $opt;
    });

    // 4️⃣ پاس دادن به Blade
    return view('welcome', ['options' => $options]);




});
