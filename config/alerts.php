<?php if (!empty($_SESSION['alert'])):
    $alert = $_SESSION['alert'];
?>
<script>
    document.addEventListener("DOMContentLoaded", function () {

    <?php if ($alert['type'] === 'notyf'): ?>
        const notyf = new Notyf({
            duration: 4000,
            position: {
                x: 'right',
                y: 'top'
            },
            ripple: true,
            dismissible: false
        });

        notyf.<?= $alert['status'] ?>("<?= $alert['message'] ?>");
    <?php endif; ?>

    <?php if ($alert['type'] === 'sweetalert'): ?>
        Swal.fire({
            icon: "<?= $alert['status'] ?>",
            title: "<?= ucfirst($alert['status']) ?>",
            text: "<?= $alert['message'] ?>",
            timer: 3000,
            showConfirmButton: false
        });
    <?php endif; ?>

    });
</script>
<?php 
unset($_SESSION['alert']);
endif; ?>
