// src/lib/ireland-map.ts
// Build-time projection for the self-contained Ireland map.
//
// Coastline geometry (Natural Earth 10m Land, public domain) is projected with
// a plain Mercator formula and emitted as static SVG path data, so the page
// needs no mapping library, tile server, API key or external request.
import irelandLand from '../data/geo/ireland-land.json';

export type IrelandMapLabelSide = 'left' | 'right' | 'up' | 'down';

export type IrelandMapMarkerInput = {
  lat: number;
  lng: number;
  label: string;
  description?: string;
  href?: string;
  labelSide?: IrelandMapLabelSide;
  /** place of interest (gold dot) · experience/link (teal dot) · accommodation (house icon). */
  kind?: 'place' | 'experience' | 'stay';
  /** External website (accommodation) — used for the accessible list beneath the map. */
  url?: string;
  /** Accommodation grouping: ids of the stays represented by this marker. */
  stayIds?: string[];
  /** Accommodation grouping: region label (matches the Where to stay panel). */
  region?: string;
  /** Number of grouped stays (rendered as a count badge when > 1). */
  clusterCount?: number;
};

export type IrelandMapMarker = IrelandMapMarkerInput & {
  x: number;
  y: number;
  side: IrelandMapLabelSide;
};

export type IrelandMapModel = {
  width: number;
  height: number;
  landPath: string;
  markers: IrelandMapMarker[];
};

type Ring = number[][];

/** Geographic extent fitted inside the SVG viewBox (island of Ireland). */
const BOUNDS = {
  minLon: -10.65,
  maxLon: -5.3,
  minLat: 51.35,
  maxLat: 55.5,
};

/** Equirectangular x (radians) and Mercator y for SVG projection. */
const mercX = (lng: number) => (lng * Math.PI) / 180;
const mercY = (lat: number) => Math.log(Math.tan(Math.PI / 4 + (lat * Math.PI) / 360));

function ringToPath(ring: Ring, project: (lng: number, lat: number) => [number, number]): string {
  let d = '';
  for (let i = 0; i < ring.length; i++) {
    const [x, y] = project(ring[i][0], ring[i][1]);
    d += `${i === 0 ? 'M' : 'L'}${x.toFixed(1)} ${y.toFixed(1)}`;
  }
  return `${d}Z`;
}

export function buildIrelandMapModel(options: {
  markers: IrelandMapMarkerInput[];
  width?: number;
  height?: number;
  padding?: number;
}): IrelandMapModel {
  const width = options.width ?? 720;
  const height = options.height ?? 880;
  const padding = options.padding ?? 28;

  const xMin = mercX(BOUNDS.minLon);
  const xMax = mercX(BOUNDS.maxLon);
  const yMin = mercY(BOUNDS.minLat);
  const yMax = mercY(BOUNDS.maxLat);

  const scale = Math.min(
    (width - padding * 2) / (xMax - xMin),
    (height - padding * 2) / (yMax - yMin),
  );
  const offsetX = padding + (width - padding * 2 - (xMax - xMin) * scale) / 2;
  const offsetY = padding + (height - padding * 2 - (yMax - yMin) * scale) / 2;

  const project = (lng: number, lat: number): [number, number] => [
    offsetX + (mercX(lng) - xMin) * scale,
    offsetY + (yMax - mercY(lat)) * scale,
  ];

  // GeoJSON: MultiPolygon -> polygons -> rings -> [lng, lat] positions.
  const geometry = irelandLand.features[0].geometry as {
    type: 'MultiPolygon';
    coordinates: Ring[][];
  };
  let landPath = '';
  for (const polygon of geometry.coordinates) {
    for (const ring of polygon) {
      if (ring.length > 2) landPath += ringToPath(ring, project);
    }
  }

  const markers: IrelandMapMarker[] = options.markers.map((marker) => {
    const [x, y] = project(marker.lng, marker.lat);
    return { ...marker, x, y, side: marker.labelSide ?? 'right' };
  });

  return { width, height, landPath, markers };
}
