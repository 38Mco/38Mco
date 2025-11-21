document.querySelectorAll('.buy-btn').forEach(function(btn) {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        const machineType = btn.getAttribute('data-machine');
        const price = btn.getAttribute('data-price');

        fetch('buy_machine.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'machineType=' + encodeURIComponent(machineType) + '&price=' + encodeURIComponent(price)
        })
        .then(res => res.json())
        .then(data => {
            document.getElementById('purchaseResult_' + machineType).textContent = data.message;
        if(data.success){
            loaduserdata();
        }
        });
    });
});
