@extends('layouts.app')

@section('content')
<div class="card shadow-sm mx-auto text-center p-4" style="max-width: 500px;">
    <h3 class="mb-3">Study Timer</h3>
    <div class="mb-3">
        <label class="form-label">Set Minutes:</label>
        <input type="number" id="minutesInput" class="form-control text-center mx-auto" style="max-width: 150px;" value="25" min="1" max="180">
    </div>
    <h1 id="display" class="display-2 fw-bold my-3">25:00</h1>
    <div class="d-flex justify-content-center gap-2">
        <button onclick="startTimer()" class="btn btn-success px-4">Start</button>
        <button onclick="pauseTimer()" class="btn btn-warning px-4">Pause</button>
        <button onclick="resetTimer()" class="btn btn-danger px-4">Reset</button>
    </div>
</div>

<script>
    let timerInterval = null;
    let timeLeft = 25 * 60;

    function updateDisplay() {
        let mins = Math.floor(timeLeft / 60);
        let secs = timeLeft % 60;
        document.getElementById('display').textContent =
            String(mins).padStart(2, '0') + ':' + String(secs).padStart(2, '0');
    }

    function startTimer() {
        if (timerInterval) return;
        timerInterval = setInterval(() => {
            if (timeLeft > 0) {
                timeLeft--;
                updateDisplay();
            } else {
                clearInterval(timerInterval);
                timerInterval = null;
                alert('Study session finished! Great job!');
            }
        }, 1000);
    }

    function pauseTimer() {
        clearInterval(timerInterval);
        timerInterval = null;
    }

    function resetTimer() {
        pauseTimer();
        let mins = parseInt(document.getElementById('minutesInput').value) || 25;
        timeLeft = mins * 60;
        updateDisplay();
    }

    document.getElementById('minutesInput').addEventListener('change', resetTimer);
</script>
@endsection