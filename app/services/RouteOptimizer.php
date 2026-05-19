<?php
// app/services/RouteOptimizer.php

class RouteOptimizer
{
    private float $avgSpeedKmH = 30.0;
    private int $serviceTimeMinutes = 20;

    /**
     * Calcula la ruta óptima usando una heurística de Vecino Más Cercano
     * considerando Ventanas Horarias (VRPTW) y Capacidad.
     */
    public function optimize(array $vehicle, array $requests, string $startTime = '08:00:00', ?array $destination = null): array
    {
        $currentLat = 4.6097; // Coordenada base (ej. Centro de Despacho Bogotá)
        $currentLng = -74.0817;
        $currentTime = strtotime($startTime);

        $capacityKg = (float) ($vehicle['capacidad_kg'] ?? 0);
        $loadKg = 0.0;

        $route = [];
        $unvisited = $requests;
        $distanciaTotal = 0.0;

        while (!empty($unvisited)) {
            $bestNext = null;
            $bestIndex = -1;
            $minDistance = INF;
            $etaCandidate = 0;

            foreach ($unvisited as $index => $req) {
                $dist = $this->haversine($currentLat, $currentLng, (float) $req['lat'], (float) $req['lng']);
                $travelTimeSec = (int) (($dist / $this->avgSpeedKmH) * 3600);
                $arrivalTime = $currentTime + $travelTimeSec;

                // Ventana horaria
                $windowStart = strtotime($req['ventana_inicio']);
                $windowEnd = strtotime($req['ventana_fin']);

                // Si llegamos antes, esperamos
                $actualArrival = max($arrivalTime, $windowStart);

                // Validar Capacidad Hard Constraint
                $newLoadKg = $loadKg + (float) $req['peso_kg'];

                if ($newLoadKg <= $capacityKg && $actualArrival <= $windowEnd) {
                    if ($dist < $minDistance) {
                        $minDistance = $dist;
                        $bestNext = $req;
                        $bestIndex = $index;
                        $etaCandidate = (int) $actualArrival;
                    }
                }
            }

            if ($bestNext) {
                $loadKg += (float) $bestNext['peso_kg'];

                $bestNext['distancia_tramo'] = round($minDistance, 2);
                $bestNext['eta'] = date('H:i', $etaCandidate);
                $bestNext['capacidad_libre_kg'] = $capacityKg - $loadKg;

                $route[] = $bestNext;

                $currentLat = (float) $bestNext['lat'];
                $currentLng = (float) $bestNext['lng'];
                $currentTime = (int) ($etaCandidate + ($this->serviceTimeMinutes * 60));

                unset($unvisited[$bestIndex]);
            } else {
                // No hay más puntos alcanzables por capacidad o tiempo
                break;
            }
        }

        // --- TRAMO FINAL AL DESTINO ---
        if ($destination) {
            $distFinal = $this->haversine($currentLat, $currentLng, (float) $destination['lat'], (float) $destination['lng']);
            $travelTimeSec = (int) (($distFinal / $this->avgSpeedKmH) * 3600);
            $arrivalTime = $currentTime + $travelTimeSec;

            $route[] = [
                'id' => null,
                'obra_nombre' => $destination['nombre'],
                'razon_social' => 'UNIDAD OPERATIVA (DESTINO)',
                'lat' => $destination['lat'],
                'lng' => $destination['lng'],
                'distancia_tramo' => round($distFinal, 2),
                'eta' => date('H:i', $arrivalTime),
                'peso_kg' => 0,
                'capacidad_libre_kg' => $capacityKg - $loadKg,
                'ventana_inicio' => '-',
                'ventana_fin' => '-',
                'is_destination' => true
            ];
            $currentTime = $arrivalTime;
            $distanciaTotal += $distFinal;
        }

        $puntosRuta = array_filter(array_column($route, 'distancia_tramo'));
        $distanciaTotal = array_sum(array_column($route, 'distancia_tramo'));

        return [
            'vehiculo' => $vehicle,
            'ruta' => $route,
            'resumen' => [
                'puntos_visitados' => count(array_filter($route, fn($r) => $r['id'] !== null)),
                'carga_total_kg' => $loadKg,
                'distancia_total' => round($distanciaTotal, 2),
                'finaliza_aprox' => date('H:i', $currentTime)
            ]
        ];
    }

    private function haversine(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadius = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLng / 2) * sin($dLng / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $earthRadius * $c;
    }
}
