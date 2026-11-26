<?php
// Declarative config for each entity: used by ResourceController (generic CRUD).
return [
  'tailors' => [
    'title' => 'Tailors', 'singular' => 'Tailor', 'table' => 'tailors', 'pk' => 'tailor_id',
    'sql'   => 'SELECT tailor_id, photo, full_name, phone, specialty FROM tailors', 'image_cols' => ['photo'],
    'search'=> ['full_name', 'phone', 'specialty'], 'order' => 'full_name',
    'columns' => ['photo' => 'Photo', 'full_name' => 'Name', 'phone' => 'Phone', 'specialty' => 'Specialty'],
    'fields' => [
      ['name'=>'full_name','label'=>'Full name','type'=>'text','required'=>true,'max'=>100],
      ['name'=>'phone','label'=>'Phone','type'=>'phone','required'=>true],
      ['name'=>'specialty','label'=>'Specialty','type'=>'text','max'=>100],
      ['name'=>'photo','label'=>'Photo (JPG/PNG/WebP, max 2MB)','type'=>'image'],
    ],
  ],
  'customers' => [
    'title' => 'Customers', 'singular' => 'Customer', 'table' => 'customers', 'pk' => 'customer_id',
    'sql'   => 'SELECT customer_id, photo, full_name, phone, measurements FROM customers', 'image_cols' => ['photo'],
    'search'=> ['full_name', 'phone', 'measurements'], 'order' => 'full_name',
    'columns' => ['photo' => 'Photo', 'full_name' => 'Name', 'phone' => 'Phone', 'measurements' => 'Measurements'],
    'fields' => [
      ['name'=>'full_name','label'=>'Full name','type'=>'text','required'=>true,'max'=>100],
      ['name'=>'phone','label'=>'Phone','type'=>'phone','required'=>true],
      ['name'=>'measurements','label'=>'Measurements (cm)','type'=>'textarea','max'=>1000],
      ['name'=>'photo','label'=>'Customer photo (JPG/PNG/WebP, max 2MB)','type'=>'image'],
    ],
  ],
  'orders' => [
    'title' => 'Orders', 'singular' => 'Order', 'table' => 'orders', 'pk' => 'order_id',
    'image_cols' => ['photo'],
    'sql'   => 'SELECT o.order_id, o.photo, c.full_name AS customer, t.full_name AS tailor, o.garment_type, o.amount, o.due_date, o.status
                FROM orders o JOIN customers c ON c.customer_id = o.customer_id JOIN tailors t ON t.tailor_id = o.tailor_id',
    'search'=> ['c.full_name', 't.full_name', 'o.garment_type', 'o.status'], 'order' => 'o.due_date',
    'columns' => ['photo'=>'Photo','customer'=>'Customer','tailor'=>'Tailor','garment_type'=>'Garment','amount'=>'Amount (RWF)','due_date'=>'Due','status'=>'Status'],
    'fields' => [
      ['name'=>'customer_id','label'=>'Customer','type'=>'select','required'=>true,
        'options'=>['table'=>'customers','value'=>'customer_id','label'=>'full_name']],
      ['name'=>'tailor_id','label'=>'Tailor','type'=>'select','required'=>true,
        'options'=>['table'=>'tailors','value'=>'tailor_id','label'=>'full_name']],
      ['name'=>'garment_type','label'=>'Garment type','type'=>'text','required'=>true,'max'=>80],
      ['name'=>'amount','label'=>'Amount (RWF)','type'=>'number','required'=>true],
      ['name'=>'due_date','label'=>'Due date','type'=>'date','required'=>true],
      ['name'=>'status','label'=>'Status','type'=>'enum','required'=>true,
        'enum'=>['pending','in_progress','ready','delivered','cancelled']],
      ['name'=>'photo','label'=>'Garment photo / design reference (JPG/PNG/WebP, max 2MB)','type'=>'image'],
    ],
  ],
  'users' => [
    'title' => 'Users', 'singular' => 'User', 'table' => 'users', 'pk' => 'user_id', 'admin_only' => true,
    'sql'   => 'SELECT user_id, photo, username, email, role, created_at FROM users', 'image_cols' => ['photo'],
    'search'=> ['username', 'email', 'role'], 'order' => 'username',
    'columns' => ['photo'=>'Photo','username'=>'Username','email'=>'Email','role'=>'Role','created_at'=>'Created'],
    'fields' => [
      ['name'=>'username','label'=>'Username','type'=>'text','required'=>true,'max'=>50],
      ['name'=>'email','label'=>'Email','type'=>'email','required'=>true,'max'=>120],
      ['name'=>'role','label'=>'Role','type'=>'enum','required'=>true,'enum'=>['admin','staff']],
      ['name'=>'password','label'=>'Password (min 8; leave blank on edit to keep)','type'=>'password'],
      ['name'=>'photo','label'=>'Profile photo (JPG/PNG/WebP, max 2MB)','type'=>'image'],
    ],
  ],
];
