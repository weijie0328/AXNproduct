<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
</head>
<body>

<h1>📦 Product Inventory Management API (Laravel 11)</h1>

<p>
A RESTful API built with <strong>Laravel 11</strong> for managing products, categories, and suppliers with authentication, filtering, pagination, and testing support.
</p>

<hr>

<h2>🏗 Tech Stack</h2>
<ul>
    <li>Laravel 11</li>
    <li>XAMPP (PHP 8.2 + MySQL)</li>
    <li>Laravel Sanctum</li>
    <li>PHPUnit</li>
</ul>

<hr>

<h2>⚙️ Installation</h2>

<h3>1. Clone repository</h3>
<pre><code>git clone https://github.com/your-username/your-repo.git
cd your-repo</code></pre>

<h3>2. Install dependencies</h3>
<pre><code>composer install</code></pre>

<h3>3. Setup environment</h3>
<pre><code>cp .env.example .env
php artisan key:generate</code></pre>

<h3>4. Configure database</h3>
<pre><code>DB_DATABASE=your_db
DB_USERNAME=root
DB_PASSWORD=</code></pre>

<h3>5. Run migrations & seeders</h3>
<pre><code>php artisan migrate:fresh --seed</code></pre>

<h3>6. Start server</h3>
<pre><code>php artisan serve</code></pre>

<p>API runs at: <code>http://127.0.0.1:8000</code></p>

<hr>

<h2>🔐 Authentication (Sanctum)</h2>

<h3>Login API</h3>
<pre><code>POST /api/login</code></pre>

<h4>Request</h4>
<pre><code>{
  "email": "test1@example.com",
  "password": "password"
}</code></pre>

<h4>Response</h4>
<pre><code>{
  "token": "1|xxxxx",
  "user": {
    "id": 1,
    "name": "Test User1"
  }
}</code></pre>

<hr>

<h2>📦 API Endpoints (Authorization Bearer {token} get from Sanctum response )</h2>

<table border="1" cellpadding="6">
    <tr>
        <th>Method</th>
        <th>Endpoint</th>
        <th>Description</th>
    </tr>
    <tr>
        <td>GET</td>
        <td>/api/products</td>
        <td>List products (pagination + filtering)</td>
    </tr>
    <tr>
        <td>POST</td>
        <td>/api/products</td>
        <td>
            Create product <br>
            {
              "category_id": 1,
              "name": "Laptop",
              "description": "Gaming laptop with RTX GPU",
              "price": 5000,
              "stock": 10,
              "supplier_ids": [1, 2]
            }
        </td>
    </tr>
    <tr>
        <td>GET</td>
        <td>/api/products/{id}</td>
        <td>Get product</td>
    </tr>
    <tr>
        <td>PUT</td>
        <td>/api/products/{id}</td>
        <td>Update product</td>
    </tr>
    <tr>
        <td>DELETE</td>
        <td>/api/products/{id}</td>
        <td>Soft delete product</td>
    </tr>
</table>

<hr>

<h2>🔎 Filtering Example</h2>
<pre><code>GET /api/products?min_price=100&max_price=500&category_id=1&stock=10</code></pre>

<hr>

<h2>📄 Pagination</h2>
<pre><code>GET /api/products?page=2</code></pre>

<p>Response includes:</p>
<pre><code>{
  "data": [],
  "links": {},
  "meta": {}
}</code></pre>

<hr>

<h2>🧪 Testing</h2>
<pre><code>php artisan test</code></pre>

<p>Includes:</p>
<ul>
    <li>Authentication tests</li>
    <li>Product CRUD tests</li>
    <li>Filtering tests</li>
    <li>Pagination tests</li>
    <li>Soft delete tests</li>
</ul>

<hr>

<h2>🌱 Seed Data</h2>
<pre><code>Email: test1@example.com
Password: password</code></pre>

<hr>

</body>
</html>
