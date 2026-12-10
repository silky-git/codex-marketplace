<?php

return [

    'invoice_new_customer' => [
        'subject'       => '{number_number} 송장이 생성됨',
        'body'          => '{customer_name} 님께, 우리는 당신을 위해 다음의 청구서를 준비했습니다.<br /><br /> 다음 링크에서 송장 세부 정보를 보고 결제를 진행할 수 있습니다. <a href="{hbr_guest_link}">{hbr_number}/a.궁금하신 점이 있으시면 언제든지 문의해 주십시오. 감사합니다. {br /}{company_name}',
    ],

    'invoice_remind_customer' => [
        'subject'       => '{number_number} 인보이스 연체통지서',
        'body'          => '{customer_name}님께, {strong}{invoice_number} 송장에 대한 기한이 지난 통지입니다.<br /><br /> 송장 총계는 {invoice_total}이며, {invoice_due_date}이(가) 예정되었습니다.<br /><br /> 다음 링크에서 송장 세부 정보를 보고 결제를 진행할 수 있습니다. <a href="{hbr_guest_link}">{hbr_number}/a.감사합니다,{br /}{company_name}',
    ],

    'invoice_remind_admin' => [
        'subject'       => '{number_number} 인보이스 연체통지서',
        'body'          => '안녕하세요, {strong}{invoice_number} 송장에 대한 연체 통지를 받았습니다.<br /><br /> 송장 총계는 {invoice_total}이며, {invoice_due_date}이(가) 예정되었습니다.<br /><br /> 송장 세부 사항은 다음 링크에서 확인할 수 있습니다: <a href="{hbr_admin_link}">{hbr_number}<a.감사합니다,{br /}{company_name}',
    ],

    'invoice_recur_customer' => [
        'subject'       => '{number_number} 반복 송장이 생성됨',
        'body'          => '{customer_name} 님께, 귀하의 반복적인 회람을 근거로 하여, 다음 청구서를 준비했습니다. {strong}{invoice_number}.<br /><br /> 다음 링크에서 송장 세부 정보를 보고 결제를 진행할 수 있습니다. <a href="{hbr_guest_link}">{hbr_number}/a.궁금하신 점이 있으시면 언제든지 문의해 주십시오.감사합니다,{br /}{company_name}',
    ],

    'invoice_recur_admin' => [
        'subject'       => '{number_number} 반복 송장이 생성됨',
        'body'          => '안녕하세요, {customer_name}개의 반복 동그라미를 기준으로 {invoice_number}개의 송장이 자동으로 생성되었습니다.<br /><br /> 송장 세부 사항은 다음 링크에서 확인할 수 있습니다: <a href="{hbr_admin_link}">{hbr_number}<a.<br /><br />감사합니다,<br />{company_name}',
    ],

    'invoice_payment_customer' => [
        'subject'       => '{invoice_number} 송장에 대한 지급이 수신됨',
        'body'          => '{customer_name} 님, 결제해 주셔서 감사합니다. 아래에서 지불 세부 정보를 찾으십시오.<br />--------------------------------------------------------------------------<br />금액: <strong>{transaction_total}<strong_date} 날짜:<strong_number}다음 링크의 꼬리: <a href="{hba_guest_link}">{hba_number}<a].궁금하신 점이 있으시면 언제든지 문의해 주십시오.<br /><br />감사합니다,<br />{company_name}',
    ],

    'invoice_payment_admin' => [
        'subject'       => '{invoice_number} 송장에 대한 지급이 수신됨',
        'body'          => '안녕하세요, {br />{customer_name}이(가) 송장에 대한 대금을 기록했습니다.<br /><br /> 송장 세부 사항은 다음 링크에서 확인할 수 있습니다: <a href="{hbr_admin_link}">{hbr_number}<a.<br /><br />감사합니다,<br />{company_name}',
    ],

    'bill_remind_admin' => [
        'subject'       => '{bill_number} 청구서 알림',
        'body'          => '안녕하세요, {vendor_name} 어음에 대한 통지서입니다.어음 총계는 {bill_total}이며, {bill_due_date}이(가) 만기입니다.청구서의 세부 사항은 다음 링크에서 확인할 수 있습니다: <a href="{bill_admin_link}"}{bill_number}<a.<br /><br />감사합니다,<br />{company_name}',
    ],

    'bill_recur_admin' => [
        'subject'       => '{bill_number} 반복 청구서 생성됨',
        'body'          => '안녕하세요. {vendor_name}개의 순환 원을 기준으로 {br_number}개의 청구서가 자동으로 생성되었습니다.청구서의 세부 사항은 다음 링크에서 확인할 수 있습니다: <a href="{bill_admin_link}"}{bill_number}<a.<br /><br />감사합니다,<br />{company_name}',
    ],

    'revenue_new_customer' => [
        'subject'       => '{revenue_date} 지급 생성됨',
        'body'          => '{customer_name}님께, 우리는 다음의 지불을 준비했습니다. <br /><br /> 다음 링크에서 결제 세부 정보를 볼 수 있습니다. <a href="{hbr_guest_link}">{hbr_date}.질문이 있으시면 언제든지 연락 주십시오.<br /><br />감사합니다,<br />{company_name}',
    ],

    'payment_new_vendor' => [
        'subject'       => '{revenue_date} 지급 생성됨',
        'body'          => '{vendor_name}님께, 우리는 다음의 지불을 준비했습니다. <br /><br /> 지급 세부 정보는 다음 링크에서 확인할 수 있습니다. <a href="{payment_admin_link}"}{payment_date}.질문이 있으시면 언제든지 연락 주십시오.<br /><br />감사합니다,<br />{company_name}',
    ],
];
