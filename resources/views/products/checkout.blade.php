@extends('layouts.app')

@section('content')
<div class="container text-center">

    <!-- Page title -->
    <h1>Scan KHQR to Pay</h1>

    <!-- Show product name and price -->
    <p>
        <strong>{{ $product->name }}</strong> - 
        {{ number_format($product->price, 0)}}$
    </p>

    <!-- If QR code exists -->
    @if ($qr)
        <!-- Generate KHQR image -->
        {{ QrCode::size(300)->generate($qr) }}

        <!-- MD5 reference for transaction checking -->
        <p class="mt-3">MD5: {{$md5}}</p>

        <p class="text-muted">
            Scan this QR code using Bakong app to make a payment.
        </p>
    @else
        <!-- Error if QR not generated -->
        <p class="text-danger">
            Failed to generate QR code. Please try again.
        </p>
    @endif

    <!-- Countdown timer -->
    <div class="mt-4">
        <h3 class="text-danger fw-bold" id="countdown">120</h3>
        <p class="text-muted">
            This page will expire in <span id="seconds">120</span> seconds.
        </p>
    </div>

    <!-- Back button -->
    <a href="{{ route('home') }}" class="btn btn-primary">
        Back to stop
    </a>
</div>

<script>
    // Total countdown time (seconds)
    let seconds = 120;

    const countdownElement = document.getElementById('countdown');
    const secondesText = document.getElementById('seconds');

    // Run every 1 second
    const time = setInterval(() => {
        seconds--;

        // Update UI
        countdownElement.textContent = seconds;
        secondesText.textContent = seconds;

        // While time is not expired
        if (seconds > 0) {

            // Call backend to verify payment
            fetch("{{ route('verify.transaction') }}", {
                method: "POST",
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    md5: '{{ $md5 }}'
                })
            })
            .then(response => response.json())
            .then(data => {

                // Payment success
                if (data.responseCode === 0) {
                    clearInterval(time);
                    alert('Payment successful!');
                    window.location.href = "{{ route('home') }}";
                }

                // Payment failed
                else if (data.failed) {
                    alert('Payment failed. Please try again.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        }

        // When time is expired
        if (seconds <= 0) {
            clearInterval(time);
            alert('QR code expired. Please try again.');
            window.location.href = "{{ route('home') }}";
        }
    }, 1000);
</script>
@endsection
