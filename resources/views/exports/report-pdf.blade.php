@extends('exports.pdf-layout')

@section('content')
    <h2 style="margin:0 0 8px;font-size:16px;">تقرير المدفوعات — {{ $subtitle }}</h2>

    <table style="margin-bottom:16px;width:100%;">
        <tr>
            <td style="border:1px solid #e4e4e7;padding:10px;background:#fafafa;"><strong>عدد المدفوعات</strong><br>{{ $summary['count'] }}</td>
            <td style="border:1px solid #e4e4e7;padding:10px;background:#fafafa;"><strong>إجمالي التحصيل</strong><br>{{ number_format($summary['total'], 2) }}</td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>التاريخ</th>
                <th>العميل</th>
                <th>العقد</th>
                <th>المبلغ</th>
                <th>الطريقة</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($payments as $payment)
                <tr>
                    <td>{{ $payment->payment_date->format('Y/m/d') }}</td>
                    <td>{{ $payment->customer->name }}</td>
                    <td>{{ $payment->contract->contract_number }}</td>
                    <td>{{ number_format((float) $payment->amount, 2) }}</td>
                    <td>{{ $payment->payment_method->label() }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
