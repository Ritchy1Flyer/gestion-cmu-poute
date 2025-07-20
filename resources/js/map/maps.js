import { Map, View } from "ol";
import TileLayer from "ol/layer/Tile";
import VectorLayer from "ol/layer/Vector";
import VectorSource from "ol/source/Vector";
import OSM from "ol/source/OSM";
import GeoJSON from "ol/format/GeoJSON";
import Style from "ol/style/Style";
import Fill from "ol/style/Fill";
import Stroke from "ol/style/Stroke";
import Icon from "ol/style/Icon";
import RBush from "rbush";

import Text from "ol/style/Text";

// Couche de base OpenStreetMap
const baseLayer = new TileLayer({
    source: new OSM(),
});

// Couche Commune de Pout (transparente)
const poutLayer = new VectorLayer({
    source: new VectorSource({
        url: "/map-pout/commune_de_Pout.geojson",
        format: new GeoJSON(),
    }),
    style: new Style({
        fill: new Fill({
            color: "rgba(191, 255, 0, 0.3)", // Bleu avec transparence
        }),
        stroke: new Stroke({
            color: "#0000FF",
            width: 2,
        }),
    }),
});

// Couche Structure de Santé (icône hôpital)
const structureSanteLayer = new VectorLayer({
    source: new VectorSource({
        url: "/map-pout/structure_de_santé.geojson",
        format: new GeoJSON(),
    }),
    style: function (feature) {
        return new Style({
            image: new Icon({
                src: "images/images-map/hospital.png",
                scale: 0.05,
            }),
            text: new Text({
                text: feature.get("Nom") || "",
                font: "12px sans-serif",
                fill: new Fill({ color: "#000" }),
                stroke: new Stroke({ color: "#fff", width: 2 }),
                offsetY: -20, // texte au-dessus de l’icône
            }),
        });
    },
});

// Couche Pharmacie non conventionnée (icône pharmacie)
const pharmacieLayer = new VectorLayer({
    source: new VectorSource({
        url: "/map-pout/pharmacie _non_conventionn.geojson",
        format: new GeoJSON(),
    }),
    style: function (feature) {
        return new Style({
            image: new Icon({
                src: "images/images-map/add.png",
                scale: 0.05,
            }),
            text: new Text({
                text: feature.get("Nom") || "", // Assure-toi que ton GeoJSON a une propriété "Nom"
                font: "12px sans-serif",
                fill: new Fill({ color: "#000" }),
                stroke: new Stroke({ color: "#fff", width: 2 }),
                offsetY: -20,
            }),
        });
    },
});
const pharmacieconv = new VectorLayer({
    source: new VectorSource({
        url: "/map-pout/pharmacie_conventionn.geojson",
        format: new GeoJSON(),
    }),
    style: function (feature) {
        return new Style({
            image: new Icon({
                src: "images/images-map/plus.png",
                scale: 0.05,
            }),
            text: new Text({
                text: feature.get("Nom") || "", // Nom de la pharmacie (doit exister dans le GeoJSON)
                font: "12px sans-serif",
                fill: new Fill({ color: "#000" }),
                stroke: new Stroke({ color: "#fff", width: 2 }),
                offsetY: -20,
            }),
        });
    },
});

// Carte
const map = new Map({
    target: "map",
    layers: [
        baseLayer,
        poutLayer,
        structureSanteLayer,
        pharmacieLayer,
        pharmacieconv,
    ],
    view: new View({
        center: [-17.07, 14.77], // Centrage approximatif sur Pout
        zoom: 13,
        projection: "EPSG:4326",
    }),
});
