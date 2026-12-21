<?php
    $data = [
        'error_code' => 404,
        'error_message' => "The page you are looking for was not found"
    ];
?>

<div class="container">
    <section class="error-404">
        <h1>Error {{ error_code }}</h1>
        <p>{{ error_message }}</p>
        <a href="/" class="button">Return home</a>
    </section>
</div>
