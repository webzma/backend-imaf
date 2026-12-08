@php
    $presidente = config('certificado.presidente');

    $nombreEstudiante = trim($estudiante->nombre);
    $largoNombre = mb_strlen($nombreEstudiante);
    $tamanoNombre = $largoNombre > 50 ? 18
        : ($largoNombre > 42 ? 22
        : ($largoNombre > 36 ? 27
        : ($largoNombre > 31 ? 32
        : ($largoNombre > 26 ? 36 : 40))));

    $nombreCurso = trim($curso->nombre);
    $nombreCurso = preg_match('/^curso\b/i', $nombreCurso) ? $nombreCurso : 'curso '.$nombreCurso;
    $largoCurso = mb_strlen('Por haber participado y aprobado el '.$nombreCurso);
    $tamanoCurso = $largoCurso > 104 ? 11 : ($largoCurso > 92 ? 12 : ($largoCurso > 80 ? 13.2 : 14.4));

    $fechaCurso = $curso->fecha_fin ?? $curso->fecha_inicio ?? now();
    $mesCurso = ucfirst($fechaCurso->locale('es')->isoFormat('MMMM')).' del año '.$fechaCurso->format('Y');

    $nombreInstructor = $profesor->user?->name ?? 'Instructor';
    $especialidadInstructor = $profesor->especialidad?->nombre;
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        @page {
            margin: 0;
            size: A4 landscape;
        }

        @font-face {
            font-family: 'Poppins';
            font-style: normal;
            font-weight: 400;
            src: url("{{ str_replace('\\', '/', resource_path('fonts/Poppins-Regular.ttf')) }}") format('truetype');
        }
        @font-face {
            font-family: 'Poppins';
            font-style: normal;
            font-weight: 500;
            src: url("{{ str_replace('\\', '/', resource_path('fonts/Poppins-Medium.ttf')) }}") format('truetype');
        }
        @font-face {
            font-family: 'Poppins';
            font-style: normal;
            font-weight: 600;
            src: url("{{ str_replace('\\', '/', resource_path('fonts/Poppins-SemiBold.ttf')) }}") format('truetype');
        }

        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: #0d5f8f;
        }

        .certificado {
            position: relative;
            width: 297mm;
            height: 210mm;
            overflow: hidden;
            page-break-inside: avoid;
        }

        .fondo {
            position: absolute;
            top: 0;
            left: 0;
            width: 297mm;
            height: 210mm;
        }

        .texto {
            position: absolute;
            left: 0;
            width: 297mm;
            text-align: center;
            line-height: 1;
        }

        .otorga {
            top: 45mm;
            font-size: 17.7pt;
            font-weight: 400;
            letter-spacing: 2pt;
            color: #2b6f95;
        }

        .titulo {
            top: 44.9mm;
            font-size: 47.5pt;
            font-weight: 600;
            letter-spacing: 2.4pt;
            color: #0a5c8e;
        }

        .a {
            top: 65.2mm;
            font-size: 19.5pt;
            font-weight: 400;
            color: #1c6f9e;
        }

        .nombre {
            top: 74.85mm;
            white-space: nowrap;
            font-size: {{ $tamanoNombre }}pt;
            font-weight: 500;
            letter-spacing: 0.3pt;
            color: #0685c4;
        }

        .cedula {
            top: 94mm;
            left: -2.7mm;
            font-size: 22pt;
            font-weight: 600;
            letter-spacing: 0.3pt;
            color: #0984c1;
        }

        .curso {
            position: absolute;
            left: -2.4mm;
            width: 297mm;
            text-align: center;
            font-size: {{ $tamanoCurso }}pt;
            font-weight: 400;
            white-space: nowrap;
            color: #4c7189;
        }

        .curso-1 {
            top: 107.9mm;
        }

        .curso-2 {
            top: 113.7mm;
        }

        .curso strong {
            font-weight: 600;
            color: #095584;
        }

        .firma {
            position: absolute;
            top: 0;
            text-align: center;
        }

        .firma-izquierda {
            left: 48.5mm;
            width: 80mm;
        }

        .firma-derecha {
            left: 181mm;
            width: 70mm;
        }

        .firma-linea {
            position: absolute;
            left: 0;
            width: 100%;
            font-size: 11pt;
            white-space: nowrap;
        }

        .firma-nombre {
            font-weight: 600;
            color: #1082ba;
        }

        .firma-detalle {
            font-weight: 400;
            color: #3986b2;
        }
    </style>
</head>
<body>
    <div class="certificado">
        <img class="fondo" src="{{ str_replace('\\', '/', public_path('certificados/fondo-certificado.jpg')) }}" alt="">

        <div class="texto otorga">SE OTORGA EL SIGUIENTE</div>
        <div class="texto titulo">CERTIFICADO</div>
        <div class="texto a">A</div>

        <div class="texto nombre">{{ $nombreEstudiante }}</div>
        <div class="texto cedula">{{ $estudiante->cedula_formateada }}</div>

        <div class="curso curso-1">
            Por haber participado y aprobado el <strong>{{ $nombreCurso }}</strong>
        </div>
        <div class="curso curso-2">
            en el mes de <strong>{{ $mesCurso }}</strong>
        </div>

        <div class="firma firma-izquierda">
            @foreach (array_merge([$presidente['nombre'], $presidente['cedula']], $presidente['cargo']) as $i => $linea)
                <div class="firma-linea {{ $i === 0 ? 'firma-nombre' : 'firma-detalle' }}"
                     style="top: {{ 146.0 + $i * 4.2 }}mm">{{ $linea }}</div>
            @endforeach
        </div>

        <div class="firma firma-derecha">
            @foreach (array_merge(
                [$nombreInstructor],
                $especialidadInstructor ? [$especialidadInstructor] : [],
                [$profesor->cedula_formateada, 'Instructor']
            ) as $i => $linea)
                <div class="firma-linea {{ $i === 0 ? 'firma-nombre' : 'firma-detalle' }}"
                     style="top: {{ 146.0 + $i * 4.2 }}mm">{{ $linea }}</div>
            @endforeach
        </div>
    </div>
</body>
</html>
