let locations = [];
let markers = [];
let userLocation = null;
let markerMap = {}; // Store markers and infoWindows by title

// ✅ Fetch parking locations from backend API
function fetchLocation() {
  fetch('api/api-locations.php')
    .then(response => {
      if (!response.ok) {
        throw new Error('Network response was not ok');
      }
      return response.json();
    })
    .then(data => {
      const promises = [];
locations = data.map(item => {
  const available_slots = parseInt(item.available_slots);
  const location = {
    lat: parseFloat(item.location_lat),
    lng: parseFloat(item.location_lon),
    title: item.name.replace(/\"/g, '"'),
    available_slots: available_slots,
    available: available_slots > 0
  };


  // 🟡 If this is the liu location (id = 10), fetch live status
  if (item.id == 10) {
    const statusPromise = fetch("get_status.php?location_id=10")
      .then(res => res.text())
      .then(status => {
        location.available = (status === "Available");
      });
    promises.push(statusPromise);
  }

  return location;
});


      // Wait for live statuses (like Hamra), then render the map
      Promise.all(promises).then(() => {
        if (userLocation) {
          locations.push(userLocation);
        }
        loadMap();
      });
    })
    .catch(error => {
      console.error('Error fetching locations:', error);
    });
}

// ✅ Declare initMap globally for Google Maps callback
window.initMap = function () {
  if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(
      (position) => {
        userLocation = {
          lat: position.coords.latitude,
          lng: position.coords.longitude,
          title: "You are here"
        };

        fetchLocation();  // Load data once user location is set
        setInterval(fetchLocation, 30000);
      },
      showError
    );
  } else {
    document.getElementById("output").textContent =
      "Geolocation is not supported by this browser.";
    fetchLocation();
  }
};

// ✅ Display map and markers
function loadMap() {
  const mapOptions = {
    center: { lat: 33.8547, lng: 35.8623 },
    zoom: 8
  };

  const map = new google.maps.Map(document.getElementById("map"), mapOptions);

  // 🔁 Clear old markers
  markers.forEach(m => m.setMap(null));
  markers = [];
  markerMap = {};

 locations.forEach(function(location) {
  const marker = new google.maps.Marker({
    position: { lat: location.lat, lng: location.lng },
    map: map,
    title: location.title,
    icon: location.title === "You are here"
      ? "http://maps.google.com/mapfiles/ms/icons/blue-dot.png"
      : undefined
  });

const slotsText = location.available_slots > 0
  ? `Available – ${location.available_slots} slot(s)`
  : `Full – 0 slots`;

const infoWindow = new google.maps.InfoWindow({
  content: `<strong>${location.title}</strong><br> 
    <strong style="color: ${location.available_slots > 0 ? "green" : "red"};">
      ${slotsText}
    </strong><br>
    <a href="https://www.google.com/maps?q=${location.lat},${location.lng}" target="_blank">
      Open in Google Maps
    </a>`
});


  marker.addListener("click", () => {
    // 🟡 If clicked location is Hamra (id = 10), fetch real-time status
    if (location.title === "Hamra") {
      fetch("get_status.php?location_id=10")
        .then(res => res.text())
        .then(status => {
          const available = status === "Available";
          infoWindow.setContent(`
            <strong>Hamra</strong><br> 
            <strong style="color: ${available ? "green" : "red"};">
              ${available ? "Available" : "Not Available"}
            </strong><br>
            <a href="https://www.google.com/maps?q=${location.lat},${location.lng}" target="_blank">
              Open in Google Maps
            </a>
          `);
          infoWindow.open(map, marker);
        });
    } else {
      infoWindow.open(map, marker);
    }
  });

  markerMap[location.title] = { marker, infoWindow };
  markers.push(marker);
});


  // 🔍 Add Google Places SearchBox
  const input = document.getElementById("search-box");
  const searchBox = new google.maps.places.SearchBox(input);
  map.controls[google.maps.ControlPosition.TOP_LEFT].push(input);

  map.addListener("bounds_changed", () => {
    searchBox.setBounds(map.getBounds());
  });

  searchBox.addListener("places_changed", () => {
    const places = searchBox.getPlaces();
    if (!places || places.length === 0) return;

    const place = places[0];
    if (!place.geometry || !place.geometry.location) return;

    map.setCenter(place.geometry.location);
    map.setZoom(15);
  });

  attachDivListeners(map);
}

function attachDivListeners(map) {
  document.querySelectorAll('.location-box').forEach(box => {
    box.addEventListener('click', () => {
      const title = box.getAttribute('data-title');
      const entry = markerMap[title];
      if (entry) {
        map.setCenter(entry.marker.getPosition());
        Object.values(markerMap).forEach(({ infoWindow }) => infoWindow.close());
        entry.infoWindow.open(map, entry.marker);
      }
    });
  });
}

function showError(error) {
  console.warn("Geolocation error:", error);
  fetchLocation();
}

function updateHamraMarker(location) {
  const entry = markerMap["Hamra"];
  if (entry) {
    entry.infoWindow.setContent(`
      <strong>${location.title}</strong><br> 
      <strong style="color: ${location.available ? "green" : "red"};">
        ${location.available ? "Available" : "Full"}
      </strong><br>
      <a href="https://www.google.com/maps?q=${location.lat},${location.lng}" target="_blank">
        Open in Google Maps
      </a>
    `);
  }
}

// 🔁 Optional: live refresh of Hamra status only
setInterval(() => {
  fetch("get_status.php?location_id=10")
    .then(res => res.text())
    .then(status => {
      const isAvailable = (status === "Available");
      const entry = markerMap["Hamra"];
      if (entry) {
        entry.infoWindow.setContent(`
          <strong>Hamra</strong><br> 
          <strong style="color: ${isAvailable ? "green" : "red"};">
            ${isAvailable ? "Available" : "Not Available"}
          </strong><br>
          <a href="https://www.google.com/maps?q=${entry.marker.getPosition().lat()},${entry.marker.getPosition().lng()}" target="_blank">
            Open in Google Maps
          </a>
        `);
      }
    });
}, 10000);


  


  