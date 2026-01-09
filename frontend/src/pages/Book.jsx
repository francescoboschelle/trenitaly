import { useState } from 'react';
import { useLocation, useNavigate, Navigate, Link } from 'react-router-dom';
import api from '../utils/api';

export default function Book() {
  const location = useLocation();
  const navigate = useNavigate();
  const [travelClass, setTravelClass] = useState('second');
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState('');

  const tripData = location.state?.trip;
  const passengers = location.state?.passengers || 1;

  if (!tripData) {
    return <Navigate to="/" />;
  }

  const basePrice = parseFloat(tripData.price);
  const classMultiplier = travelClass === 'first' ? 1.5 : 1;
  const totalPrice = basePrice * passengers * classMultiplier;

  const handleBook = async () => {
    setLoading(true);
    setError('');

    try {
      const response = await api.post('/api/bookings', {
        trip_id: tripData.trip.id,
        departure_station_id: tripData.departure_station.id,
        arrival_station_id: tripData.arrival_station.id,
        passengers,
        class: travelClass,
      });

      navigate('/bookings', { 
        state: { 
          success: true, 
          bookingCode: response.data.booking.booking_code 
        } 
      });
    } catch (err) {
      setError(err.response?.data?.message || 'Errore durante la prenotazione');
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="main-content bg-light">
      <div className="container py-4">
        <nav aria-label="breadcrumb" className="mb-4">
          <ol className="breadcrumb">
            <li className="breadcrumb-item">
              <Link to="/">
                <i className="bi bi-house me-1"></i>
                Home
              </Link>
            </li>
            <li className="breadcrumb-item active" aria-current="page">
              Conferma prenotazione
            </li>
          </ol>
        </nav>

        <div className="row justify-content-center">
          <div className="col-12">
            <h1 className="h2 mb-4 page-header">
              <i className="bi bi-ticket-perforated text-primary me-2"></i>
              Conferma prenotazione
            </h1>

            {error && (
              <div className="alert alert-danger d-flex align-items-center" role="alert">
                <i className="bi bi-exclamation-triangle-fill me-2"></i>
                <div>{error}</div>
              </div>
            )}

            <div className="row g-4">
              <div className="col-md-7">
                <div className="card booking-card h-100">
                  <div className="card-header bg-white">
                    <h5 className="card-title mb-0">
                      <i className="bi bi-info-circle text-primary me-2"></i>
                      Dettagli viaggio
                    </h5>
                  </div>
                  <div className="card-body">
                    <div className="d-flex align-items-center justify-content-between mb-4 p-3 bg-light rounded">
                      <div className="text-center">
                        <div className="time-display">{tripData.departure_time}</div>
                        <div className="fw-semibold">{tripData.departure_station.name}</div>
                        <small className="text-muted">{tripData.departure_station.city}</small>
                      </div>
                      <div className="flex-grow-1 mx-3">
                        <div className="route-line"></div>
                      </div>
                      <div className="text-center">
                        <div className="time-display">{tripData.arrival_time}</div>
                        <div className="fw-semibold">{tripData.arrival_station.name}</div>
                        <small className="text-muted">{tripData.arrival_station.city}</small>
                      </div>
                    </div>

                    <ul className="list-group list-group-flush">
                      <li className="list-group-item d-flex justify-content-between align-items-center px-0">
                        <span className="text-muted">
                          <i className="bi bi-train-front me-2"></i>
                          Treno
                        </span>
                        <span className="fw-semibold">
                          {tripData.trip.train.type} {tripData.trip.train.train_code}
                        </span>
                      </li>
                      <li className="list-group-item d-flex justify-content-between align-items-center px-0">
                        <span className="text-muted">
                          <i className="bi bi-calendar3 me-2"></i>
                          Data
                        </span>
                        <span className="fw-semibold">
                          {new Date(tripData.trip.trip_date).toLocaleDateString('it-IT', {
                            weekday: 'long',
                            year: 'numeric',
                            month: 'long',
                            day: 'numeric'
                          })}
                        </span>
                      </li>
                      <li className="list-group-item d-flex justify-content-between align-items-center px-0">
                        <span className="text-muted">
                          <i className="bi bi-people me-2"></i>
                          Passeggeri
                        </span>
                        <span className="fw-semibold">{passengers}</span>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>

              <div className="col-md-5">
                <div className="card booking-card">
                  <div className="card-header bg-white">
                    <h5 className="card-title mb-0">
                      <i className="bi bi-cart text-primary me-2"></i>
                      Riepilogo ordine
                    </h5>
                  </div>
                  <div className="card-body">
                    <div className="mb-4">
                      <label className="form-label fw-semibold">
                        <i className="bi bi-star me-1"></i>
                        Classe di viaggio
                      </label>
                      <select 
                        className="form-select form-select-lg"
                        value={travelClass} 
                        onChange={(e) => setTravelClass(e.target.value)}
                      >
                        <option value="second">Seconda classe</option>
                        <option value="first">Prima classe (+50%)</option>
                      </select>
                    </div>

                    <div className="border-top pt-3">
                      <div className="d-flex justify-content-between mb-2">
                        <span className="text-muted">Prezzo base</span>
                        <span>{basePrice.toFixed(2)} EUR</span>
                      </div>
                      <div className="d-flex justify-content-between mb-2">
                        <span className="text-muted">Passeggeri</span>
                        <span>x {passengers}</span>
                      </div>
                      {travelClass === 'first' && (
                        <div className="d-flex justify-content-between mb-2">
                          <span className="text-muted">Prima classe</span>
                          <span>+50%</span>
                        </div>
                      )}
                      <hr />
                      <div className="d-flex justify-content-between align-items-center">
                        <span className="fw-bold fs-5">Totale</span>
                        <span className="price-display">{totalPrice.toFixed(2)} EUR</span>
                      </div>
                    </div>
                  </div>
                  <div className="card-footer bg-white border-top-0 pt-0">
                    <button 
                      className="btn btn-primary btn-lg w-100"
                      onClick={handleBook}
                      disabled={loading}
                    >
                      {loading ? (
                        <>
                          <span className="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                          Prenotazione in corso...
                        </>
                      ) : (
                        <>
                          <i className="bi bi-credit-card me-2"></i>
                          Conferma e paga
                        </>
                      )}
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}
