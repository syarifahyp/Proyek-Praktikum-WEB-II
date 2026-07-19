<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Wilayah Indonesia</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background: #f9f9f9;
        }
        
        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 25px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        
        h1 {
            color: #2c3e50;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
        }
        
        p {
            margin: 10px 0;
        }
        
        strong {
            color: #2c3e50;
        }
        
        ul {
            list-style-type: none;
            padding-left: 20px;
        }
        
        ul li {
            padding: 8px 12px;
            margin: 5px 0;
            background: #ecf0f1;
            border-radius: 3px;
        }
        
        .provinsi {
            color: #2980b9;
            font-size: 1.2em;
        }
        
        .kota {
            color: #27ae60;
            margin-left: 20px;
        }
        
        .kecamatan {
            color: #8e44ad;
            margin-left: 20px;
        }
        
        .kelurahan {
            margin-left: 40px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Data Wilayah Indonesia</h1>

        @foreach($provinsi as $p)
            <p class="provinsi"><strong>Provinsi:</strong> {{ $p->nama }}</p>
            
            @foreach($p->kota as $k)
                <p class="kota"><strong>Kota:</strong> {{ $k->nama }}</p>
                
                @foreach($k->kecamatan as $kc)
                    <p class="kecamatan"><strong>Kecamatan:</strong> {{ $kc->nama }}</p>
                    
                    <div class="kelurahan">
                        <ul>
                        @foreach($kc->kelurahan as $kl)
                            <li>Kelurahan: {{ $kl->nama }}</li>
                        @endforeach
                        </ul>
                    </div>
                @endforeach
            @endforeach
        @endforeach
    </div>
</body>
</html>