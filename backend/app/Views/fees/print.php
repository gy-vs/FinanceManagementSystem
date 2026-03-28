<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>收费凭证 - <?= htmlspecialchars($record['student_name']) ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: "Microsoft YaHei", "SimHei", sans-serif; background: #f5f5f5; padding: 20px; }
        .receipt { 
            width: 400px; 
            margin: 0 auto; 
            background: #fff; 
            border: 2px solid #333;
            padding: 30px;
        }
        .receipt-header { text-align: center; border-bottom: 2px dashed #333; padding-bottom: 15px; margin-bottom: 15px; }
        .receipt-header h1 { font-size: 24px; margin-bottom: 5px; }
        .receipt-header p { font-size: 12px; color: #666; }
        .receipt-no { text-align: right; font-size: 12px; color: #666; margin-bottom: 15px; }
        .receipt-body { margin-bottom: 20px; }
        .receipt-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px dotted #ddd; }
        .receipt-row:last-child { border-bottom: none; }
        .receipt-row .label { color: #666; }
        .receipt-row .value { font-weight: bold; }
        .amount-row { 
            background: #f9f9f9; 
            padding: 15px; 
            margin: 15px 0; 
            border-radius: 4px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .amount-row .label { font-size: 16px; }
        .amount-row .value { font-size: 24px; color: #e53935; font-weight: bold; }
        .receipt-footer { 
            border-top: 2px dashed #333; 
            padding-top: 15px; 
            margin-top: 15px;
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            color: #666;
        }
        .qrcode { text-align: center; margin-top: 15px; }
        .qrcode p { font-size: 10px; color: #999; margin-top: 5px; }
        .stamp { 
            position: relative; 
            text-align: right; 
            margin-top: 30px;
        }
        .stamp::after {
            content: "已收款";
            position: absolute;
            right: 0;
            top: -20px;
            width: 60px;
            height: 60px;
            border: 3px solid #e53935;
            border-radius: 50%;
            color: #e53935;
            font-size: 14px;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            transform: rotate(-15deg);
            opacity: 0.8;
        }
        @media print {
            body { background: #fff; padding: 0; }
            .receipt { border: none; width: 100%; }
            .no-print { display: none !important; }
        }
        .print-actions { 
            text-align: center; 
            margin-bottom: 20px;
        }
        .print-actions button {
            padding: 10px 30px;
            font-size: 14px;
            background: #1976d2;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin: 0 5px;
        }
        .print-actions button:hover { background: #1565c0; }
        .print-actions .back-btn { background: #757575; }
        .print-actions .back-btn:hover { background: #616161; }
    </style>
</head>
<body>
    <div class="print-actions no-print">
        <button onclick="window.print()">打印凭证</button>
        <button class="back-btn" onclick="history.back()">返回</button>
    </div>

    <div class="receipt">
        <div class="receipt-header">
            <h1>收费凭证</h1>
            <p>培训机构财务管理系统</p>
        </div>

        <div class="receipt-no">
            凭证编号：TFS<?= str_pad($record['id'], 8, '0', STR_PAD_LEFT) ?>
        </div>

        <div class="receipt-body">
            <div class="receipt-row">
                <span class="label">学员姓名</span>
                <span class="value"><?= htmlspecialchars($record['student_name']) ?></span>
            </div>
            <div class="receipt-row">
                <span class="label">联系电话</span>
                <span class="value"><?= htmlspecialchars($record['student_phone'] ?: '-') ?></span>
            </div>
            <div class="receipt-row">
                <span class="label">所报课程</span>
                <span class="value"><?= htmlspecialchars($record['course_name'] ?: '-') ?></span>
            </div>
            <div class="receipt-row">
                <span class="label">收费类型</span>
                <span class="value"><?= htmlspecialchars($record['fee_type_name']) ?></span>
            </div>
            <div class="receipt-row">
                <span class="label">支付方式</span>
                <span class="value">
                    <?php
                    $methods = ['cash' => '现金', 'wechat' => '微信', 'alipay' => '支付宝', 'bank' => '银行转账', 'other' => '其他'];
                    echo $methods[$record['payment_method']] ?? $record['payment_method'];
                    ?>
                </span>
            </div>
            <div class="receipt-row">
                <span class="label">收费日期</span>
                <span class="value"><?= htmlspecialchars($record['payment_date']) ?></span>
            </div>
            <?php if ($record['remark']): ?>
            <div class="receipt-row">
                <span class="label">备注</span>
                <span class="value"><?= htmlspecialchars($record['remark']) ?></span>
            </div>
            <?php endif; ?>
        </div>

        <div class="amount-row">
            <span class="label">收费金额</span>
            <span class="value">¥<?= number_format($record['amount'], 2) ?></span>
        </div>

        <div class="receipt-footer">
            <div>
                <p>收款人：<?= htmlspecialchars($record['created_by_name'] ?: '-') ?></p>
                <p>打印时间：<?= date('Y-m-d H:i') ?></p>
            </div>
            <div class="stamp"></div>
        </div>

        <div class="qrcode">
            <p>本凭证为缴费证明，请妥善保管</p>
        </div>
    </div>
</body>
</html>
