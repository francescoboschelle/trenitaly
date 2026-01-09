import { useState, useEffect } from 'react';
import { useNavigate } from 'react-router-dom';
import api from '../utils/api';

export default function Home() {
  const [stations, setStations] = useState([]);
  const [departureId, setDepartureId] = useState('');
  const [arrivalId, setArrivalId] = useState('');
  const [date, setDate] = useState('');
  const [passengers, setPassengers] = useState(1);
  const [results, setResults] = useState([]);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState('');
  const [hasSearched, setHasSearched] = useState(false);
  const [popularRoutes, setPopularRoutes] = useState([]);
  const [loadingPopular, setLoadingPopular] = useState(true);
  const navigate = useNavigate();

  useEffect(() => {
    fetchStations();
    fetchPopularRoutes();
    const tomorrow = new Date();
    tomorrow.setDate(tomorrow.getDate() + 1);
    setDate(tomorrow.toISOString().split('T')[0]);
  }, []);

  const fetchStations = async () => {
    try {
      const response = await api.get('/api/stations');
      setStations(response.data.data);
    } catch (err) {
      console.error('Error fetching stations:', err);
    }
  };

  const fetchPopularRoutes = async () => {
    try {
      const response = await api.get('/api/trips/popular');
      setPopularRoutes(response.data.routes);
    } catch (err) {
      console.error('Error fetching popular routes:', err);
    } finally {
      setLoadingPopular(false);
    }
  };

  const handleSearch = async (e) => {
    e.preventDefault();
    setLoading(true);
    setError('');
    setResults([]);
    setHasSearched(true);

    try {
      const response = await api.get('/api/trips/search', {
        params: {
          departure_station_id: departureId,
          arrival_station_id: arrivalId,
          date,
          passengers,
        },
      });
      setResults(response.data.results);
    } catch (err) {
      setError(err.response?.data?.message || 'Errore nella ricerca');
    } finally {
      setLoading(false);
    }
  };

  const handleViewDetails = (result) => {
    navigate(`/trip/${result.trip.id}`, { 
      state: { 
        searchResult: result,
        departureStationId: departureId,
        arrivalStationId: arrivalId,
        passengers 
      } 
    });
  };

  const handlePopularRouteClick = async (route) => {
    const fromId = route.from_station.id.toString();
    const toId = route.to_station.id.toString();
    setDepartureId(fromId);
    setArrivalId(toId);
    
    document.querySelector('.search-card')?.scrollIntoView({ behavior: 'smooth' });
    
    setLoading(true);
    setError('');
    setResults([]);
    setHasSearched(true);
    
    try {
      const response = await api.get('/api/trips/search', {
        params: {
          departure_station_id: fromId,
          arrival_station_id: toId,
          date,
          passengers,
        },
      });
      setResults(response.data.results);
    } catch (err) {
      setError(err.response?.data?.message || 'Errore nella ricerca');
    } finally {
      setLoading(false);
    }
  };

  const swapStations = () => {
    const temp = departureId;
    setDepartureId(arrivalId);
    setArrivalId(temp);
  };

  return (
    <div className="main-content">
      <div className="hero-section">
        <div className="container">
          <div className="row justify-content-center text-center">
            <div className="col-lg-8">
              <h1 className="display-5 fw-bold mb-3">
                <i className="bi bi-train-front me-2"></i>
                Cerca il tuo treno
              </h1>
              <p className="lead opacity-75">
                Consulta orari e disponibilità dei treni in tutta Italia
              </p>
            </div>
          </div>
        </div>

        <div className="container py-4">
          <div className="row justify-content-center">
            <div className="col-lg-10">
            <div className="card search-card mb-4">
              <div className="card-body p-4">
                <form onSubmit={handleSearch}>
                  <div className="row g-3 align-items-end">
                    <div className="col-md-4">
                      <label className="form-label fw-semibold">
                        <i className="bi bi-geo-alt text-primary me-1"></i>
                        Partenza
                      </label>
                      <select
                        className="form-select form-select-lg"
                        value={departureId}
                        onChange={(e) => setDepartureId(e.target.value)}
                        required
                      >
                        <option value="">Seleziona stazione</option>
                        {stations.map((station) => (
                          <option key={station.id} value={station.id}>
                            {station.name} ({station.city})
                          </option>
                        ))}
                      </select>
                    </div>

                    <div className="col-md-1 text-center d-none d-md-block mt-0 mb-1">
                      <button 
                        type="button" 
                        className="btn btn-outline-secondary rounded-circle"
                        onClick={swapStations}
                        title="Inverti stazioni"
                      >
                        <i className="bi bi-arrow-left-right"></i>
                      </button>
                    </div>

                    <div className="col-md-4">
                      <label className="form-label fw-semibold">
                        <i className="bi bi-geo-alt-fill text-primary me-1"></i>
                        Arrivo
                      </label>
                      <select
                        className="form-select form-select-lg"
                        value={arrivalId}
                        onChange={(e) => setArrivalId(e.target.value)}
                        required
                      >
                        <option value="">Seleziona stazione</option>
                        {stations.map((station) => (
                          <option key={station.id} value={station.id}>
                            {station.name} ({station.city})
                          </option>
                        ))}
                      </select>
                    </div>

                    <div className="col-md-3 col-6">
                      <label className="form-label fw-semibold">
                        <i className="bi bi-calendar3 text-primary me-1"></i>
                        Data
                      </label>
                      <input
                        type="date"
                        className="form-control form-control-lg"
                        value={date}
                        onChange={(e) => setDate(e.target.value)}
                        required
                      />
                    </div>

                    <div className="col-md-6 col-6">
                      <label className="form-label fw-semibold">
                        <i className="bi bi-people text-primary me-1"></i>
                        Passeggeri
                      </label>
                      <input
                        type="number"
                        className="form-control form-control-lg"
                        min="1"
                        max="10"
                        value={passengers}
                        onChange={(e) => setPassengers(parseInt(e.target.value))}
                      />
                    </div>

                    <div className="col-md-6">
                      <button 
                        type="submit" 
                        className="btn btn-primary btn-lg w-100"
                        disabled={loading}
                      >
                        {loading ? (
                          <>
                            <span className="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                            Ricerca...
                          </>
                        ) : (
                          <>
                            <i className="bi bi-search me-2"></i>
                            Cerca treni
                          </>
                        )}
                      </button>
                    </div>
                  </div>
                </form>
              </div>
            </div>

            {error && (
              <div className="alert alert-danger d-flex align-items-center" role="alert">
                <i className="bi bi-exclamation-triangle-fill me-2"></i>
                <div>{error}</div>
              </div>
            )}

            {results.length > 0 && (
              <div className="mb-4">
                <h2 className="h4 mb-3 d-flex align-items-center">
                  <i className="bi bi-list-ul me-2"></i>
                  Treni disponibili
                  <span className="badge text-primary bg-white ms-2">{results.length}</span>
                </h2>
                
                <div className="d-flex flex-column gap-3">
                  {results.map((result, index) => (
                    <div key={index} className="card">
                      <div className="card-body">
                        <div className="row align-items-center">
                          <div className="col-lg-7">
                            <div className="d-flex align-items-center mb-2">
                              <div className="text-center me-3">
                                <div className="time-display">{result.departure_time}</div>
                                <small className="text-muted">{result.departure_station.city}</small>
                              </div>
                              
                              <div className="flex-grow-1 px-3">
                                <div className="route-line"></div>
                              </div>
                              
                              <div className="text-center ms-3">
                                <div className="time-display">{result.arrival_time}</div>
                                <small className="text-muted">{result.arrival_station.city}</small>
                              </div>
                            </div>
                            
                            <div className="d-flex flex-wrap gap-2 mt-3">
                              <span className="badge bg-light text-dark">
                                <i className="bi bi-train-front me-1"></i>
                                {result.trip.train.type}
                              </span>
                              <span className="badge bg-light text-dark">
                                <i className="bi bi-hash me-1"></i>
                                {result.trip.train.train_code}
                              </span>
                              <span className="badge bg-success-subtle text-success">
                                <i className="bi bi-person-check me-1"></i>
                                {result.available_seats} posti disponibili
                              </span>
                            </div>
                          </div>
                          
                          <div className="col-lg-5 mt-3 mt-lg-0">
                            <div className="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-end gap-3">
                              <div className="text-lg-end">
                                <div className="price-display">
                                  {parseFloat(result.price).toFixed(2)} EUR
                                </div>
                                <small className="text-muted">a persona</small>
                              </div>
                              <button
                                className="btn btn-primary"
                                onClick={() => handleViewDetails(result)}
                              >
                                <i className="bi bi-eye me-1"></i>
                                Dettagli
                              </button>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  ))}
                </div>
              </div>
            )}

            {results.length === 0 && !loading && hasSearched && (
              <div className="card">
                <div className="card-body empty-state">
                  <i className="bi bi-emoji-frown d-block"></i>
                  <h5>Nessun treno trovato</h5>
                  <p className="mb-0">Non ci sono treni disponibili per la tratta selezionata in questa data.</p>
                </div>
              </div>
            )}
          </div>
        </div>
        </div>
      </div>

      <div className="container py-5">
        <div className="row justify-content-center">
          <div className="col-lg-10">
            <h2 className="display-6 fw-bold mb-4 text-center">
              Tratte popolari
            </h2>
            
            {loadingPopular ? (
              <div className="text-center py-4">
                <div className="spinner-border text-primary" role="status">
                  <span className="visually-hidden">Caricamento...</span>
                </div>
              </div>
            ) : popularRoutes.length > 0 ? (
              <div className="row g-3">
                {popularRoutes.slice(0, 3).map((route, index) => (
                  <div key={index} className="col-md-6 col-lg-4">
                    <div 
                      className="card popular-route-card h-100"
                      onClick={() => handlePopularRouteClick(route)}
                      style={{ cursor: 'pointer' }}
                    >
                      <div className="card-body">
                        <div className="d-flex align-items-center mb-2 justify-content-between">
                          <span className="fw-bold text-truncate">{route.from_station.name}</span>
                          <i className="bi bi-arrow-right mx-2 text-muted"></i>
                          <span className="fw-bold text-truncate">{route.to_station.name}</span>
                        </div>
                        
                        <div className="d-flex justify-content-between align-items-center border-top pt-2">
                          <span className="badge bg-success-subtle text-success">
                            <i className="bi bi-train-front me-1"></i>
                            {route.trips_count} treni domani
                          </span>
                          <span className="fw-bold text-primary">da {parseFloat(route.price_from).toFixed(2)} EUR</span>
                        </div>
                      </div>
                    </div>
                  </div>
                ))}
              </div>
            ) : (
              <div className="alert alert-info">
                <i className="bi bi-info-circle me-2"></i>
                Nessuna tratta popolare disponibile al momento.
              </div>
            )}
          </div>
        </div>
      </div>
    </div>
  );
}
