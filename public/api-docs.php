<?php
// Simple API documentation page
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>API Documentation</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
    <main class="container">
        <h1>API Documentation</h1>
        <section>
            <h2>Endpoints</h2>
            <ul>
                <li><strong>POST /api/login</strong> - User login (JSON: email, password)</li>
                <li><strong>POST /api/register</strong> - User registration (JSON: email, password, name)</li>
                <li><strong>GET /api/user</strong> - Get current user (token required)</li>
                <li><strong>POST /api/upload</strong> - Upload file (token, multipart/form-data)</li>
                <li><strong>GET /api/health</strong> - Health check</li>
            </ul>
        </section>
        <section>
            <h2>Authentication</h2>
            <p>Use the <code>Authorization: Bearer &lt;token&gt;</code> header for protected endpoints.</p>
        </section>
    </main>
</body>
</html>
