const orderId = document.getElementById("order-id") ? document.getElementById("order-id").value : null;

if (orderId) {
    const pollingInterval = setInterval(() => {
        fetch(`../customer/check_order_status.php?order_id=${orderId}`)
            .then(response => response.json())
            .then(data => {
                const statusElement = document.getElementById("order-status");
                if (statusElement) {
                    statusElement.textContent = `Status: ${data.status.toUpperCase()}`;
                    if (data.status === 'completed' || data.status === 'cancelled') {
                        clearInterval(pollingInterval);
                        alert(`Pesanan telah ${data.status}.`);
                    }
                }
            })
            .catch(error => console.error('Error:', error));
    }, 5000); // Poll setiap 5 detik
}