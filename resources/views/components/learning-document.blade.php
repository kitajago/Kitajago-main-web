<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>{{ $title }} | Kitajago</title>
<style>body{font:16px/1.6 system-ui,sans-serif;color:#1b466d;margin:3rem auto;padding:0 1rem;max-width:48rem}header{border-bottom:3px solid #03359a}dt{font-weight:bold}dd{margin:0 0 1rem}button{font:inherit;padding:.5rem 1rem;cursor:pointer}@media print{button{display:none}}</style></head>
<body><header><strong>Kitajago</strong><h1>{{ $title }}</h1></header><dl>@foreach($details as $label => $value)<dt>{{ $label }}</dt><dd>{{ $value }}</dd>@endforeach</dl>
<button type="button" onclick="window.print()">Cetak / simpan PDF</button></body></html>
