<!DOCTYPE html>
<html>
<head>
    <title>Travel Recommender</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<h2>Travel Recommender System</h2>

<select id="category">
    <option value="beach">Beach</option>
    <option value="mountain">Mountain</option>
    <option value="city">City</option>
</select>

<select id="budget">
    <option value="low">Low</option>
    <option value="medium">Medium</option>
    <option value="high">High</option>
</select>

<button onclick="getRecommendation()">Recommend</button>

<div id="result"></div>

<script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
