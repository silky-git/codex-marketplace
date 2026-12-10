<?php

return [
  'name' => 'Shifts',
  'description' => 'Shifts',
  'title' => 'Point of sale',
  'buttons' => 
  [
    'open_register' => 'open register',
 ],
  'fields' => 
  [
    'amount' => 'Cash in register...',
    'select_branch' => 'Select location',
 ],
  'close_shift' => 
  [
    'title' => 'Close shift',
    'branch_name' => 'Branch name',
    'user_name' => 'User name',
    'total_sales' => 'Total Sales',
    'open_amount' => 'Shift Open amount',
    'refund_amount' => 'Refunded amount',
    'cash_income_amount' => 'Cash income amount',
    'card_income_amount' => 'Card income amount',
    'cash_expense_amount' => 'Cash change amount',
    'cant_close' => 'Can\'t close shift before the shift end time',
 ],
  'message' => 
  [
    'success_open' => 'Register opened successfully',
    'success_close' => 'Register closed successfully',
    'already_open' => 'Shift already open, can\'t open new shift',
    'already_close' => 'Shift already close, can\'t close shift',
    'register_closed' => 'Register closed, must open register to continue',
 ],
  'open_shift' => 'Open Shift',
  'close_shift_title' => 'Close Shift',
  'open' => 'Open',
  'module' => 'Pos',
];
