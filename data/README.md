# Data Batas Wilayah

File `batas_kedungmutih.geojson` berisi data batas wilayah Desa Kedungmutih dalam format GeoJSON.

## Cara Update Koordinat Batas

Untuk mengupdate koordinat batas wilayah sesuai dengan data resmi:

1. Buka file `batas_kedungmutih.geojson`
2. Edit array `coordinates` dalam `geometry.coordinates`
3. Format koordinat: `[longitude, latitude]`
4. Pastikan polygon tertutup (titik pertama dan terakhir sama)

## Contoh Format

```json
{
  "type": "Polygon",
  "coordinates": [[
    [110.6080, -6.7120],  // [longitude, latitude]
    [110.6120, -6.7100],
    ...
    [110.6080, -6.7120]   // Titik terakhir sama dengan pertama
  ]]
}
```

## Sumber Data

Koordinat batas wilayah dapat diperoleh dari:
- Peta resmi desa
- Data BPS (Badan Pusat Statistik)
- Data BPN (Badan Pertanahan Nasional)
- Survey GPS lapangan

