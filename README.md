# Solicitudes de Insumos

Aplicacion Laravel para gestionar solicitudes de insumos con detalle por renglones.

## Requisitos

- PHP 8.2+
- Composer
- Node.js 20+
- npm

## Clonar y ejecutar

```bash
git clone <URL_DEL_REPOSITORIO>
cd ejercicio-emma-ob
composer install
npm install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
npm run build
php artisan serve
```

Abrir en navegador:

- [http://127.0.0.1:8000](http://127.0.0.1:8000)

## Usuario de prueba

- Email: `emma@demo.com`
- Contrasena: `123456`

## Modulo de solicitudes

- `GET /solicitudes-insumos`
- `GET /solicitudes-insumos/create`
- `POST /solicitudes-insumos`
- `GET /solicitudes-insumos/{solicitud}`
- `PATCH /solicitudes-insumos/{solicitud}/autorizar`
- `PATCH /solicitudes-insumos/{solicitud}/cancelar`

## Catalogo de insumos (mantenimiento)

- `MNT001` Foco LED 9W
- `MNT002` Tornillo galvanizado 1/4
- `MNT003` Pintura vinilica blanca
- `MNT004` Cinta aislante
- `MNT005` Lubricante multiusos
