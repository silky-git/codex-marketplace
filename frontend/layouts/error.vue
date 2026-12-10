<template>
    <div class="d-flex flex-column justify-content-center align-items-center vh-100">
        <h1 class="text-primary">Page Not Found</h1>
        <img src="../static/images/404.png" alt="">

        <p>Sorry, the page you are looking for does not exist.</p>
    </div>
</template>
  
<script>
export default {
    middleware: ['route'],
    layout: 'empty', // You can specify your default layout here
}
</script>