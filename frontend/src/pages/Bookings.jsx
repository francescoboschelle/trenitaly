import { useState, useEffect } from 'react';
import { useLocation, Link } from 'react-router-dom';
import { useAuth } from '../contexts/AuthContext';
import api from '../utils/api';

export default function Bookings() {
  const { user } = useAuth();
  const location = useLocation();
  const [bookings, setBookings] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  const [success, setSuccess] = useState(
    location.state?.success ? 'Prenotazione confermata! Codice: ' + location.state.bookingCode : ''
  );

  useEffect(() => {
    if (user) {
      fetchBookings();
    }
  }, [user]);

  const fetchBookings = async () => {
    try {
      const response = await api.get('/api/bookings');
      setBookings(response.data.data);
    } catch (err) {
      setError('Errore nel caricamento delle prenotazioni');
    } finally {
      setLoading(false);
    }
  };

  const handleCancel = async (bookingId) => {
    if (!confirm('Sei sicuro di voler cancellare questa prenotazione?')) {
      return;
    }

    try {
      await api.post('/api/bookings/' + bookingId + '/cancel');
      fetchBookings();
      setSuccess('Prenotazione cancellata con successo');
    } catch (err) {
      setError(err.response?.data?.message || 'Errore nella cancellazione');
    }
  };

  return (
    <div className="main-content bg-light">
      <div className="container py-4">
        <h1 className="h2 mb-4 page-header">
          <i className="bi bi-ticket-perforated text-primary me-2"></i>
          Le mie prenotazioni
        </h1>

        {success && (
          <div className="alert alert-success d-flex align-items-center alert-dismissible fade show" role="alert">
            <i className="bi bi-check-circle-fill me-2"></i>
            <div>{success}</div>
            <button type="button" className="btn-close" onClick={() => setSuccess('')} aria-label="Close"></button>
          </div>
        )}

        {error && (
          <div className="alert alert-danger d-flex align-items-center" role="alert">
            <i className="bi bi-exclamation-triangle-fill me-2"></i>
            <div>{error}</div>
          </div>
        )}

        {loading ? (
          <div className="text-center py-5">
            <div className="spinner-border text-primary" role="status">
              <span className="visually-hidden">Caricamento...</span>
            </div>
            <p className="mt-3 text-muted">Caricamento prenotazioni...</p>
          </div>
        ) : bookings.length === 0 ? (
          <div className="card">
            <div className="card-body empty-state">
              <i className="bi bi-inbox d-block fs-1 mb-3"></i>
              <h5>Nessuna prenotazione</h5>
              <p className="mb-3">Non hai ancora effettuato prenotazioni.</p>
              <Link to="/" className="btn btn-primary">
                <i className="bi bi-search me-2"></i>
                Cerca un treno
              </Link>
            </div>
          </div>
        ) : (
          <div className="row g-4">
            {bookings.map((booking) => (
              <div key={booking.id} className="col-12">
                <div className={`card booking-card ${booking.status === 'cancelled' ? 'cancelled' : ''}`}>
                  <div className="card-body">
                    <div className="row align-items-center">
                      <div className="col-12 mb-3">
                        <div className="d-flex flex-wrap justify-content-between align-items-center gap-2">
                          <div className="d-flex align-items-center gap-3">
                            <span className="booking-code">
                              <i className="bi bi-upc me-1"></i>
                              {booking.booking_code}
                            </span>
                            <span className={`badge ${booking.status === 'confirmed' ? 'bg-success' : 'bg-danger'}`}>
                              {booking.status === 'confirmed' ? (
                                <>
                                  <i className="bi bi-check-circle me-1"></i>
                                  Confermato
                                </>
                              ) : (
                                <>
                                  <i className="bi bi-x-circle me-1"></i>
                                  Cancellato
                                </>
                              )}
                            </span>
                          </div>
                          <span className="text-muted small">
                            <i className="bi bi-calendar3 me-1"></i>
                            {new Date(booking.trip.trip_date).toLocaleDateString('it-IT', {
                              weekday: 'long',
                              year: 'numeric',
                              month: 'long',
                              day: 'numeric'
                            })}
                          </span>
                        </div>
                      </div>

                      <div className="col-lg-5 mb-3 mb-lg-0">
                        <div className="d-flex align-items-center">
                          <div className="text-center">
                            <div className="fw-bold fs-5">{booking.departure_station.city}</div>
                            <small className="text-muted">{booking.departure_station.name}</small>
                          </div>
                          <div className="flex-grow-1 mx-3">
                            <div className="route-line"></div>
                          </div>
                          <div className="text-center">
                            <div className="fw-bold fs-5">{booking.arrival_station.city}</div>
                            <small className="text-muted">{booking.arrival_station.name}</small>
                          </div>
                        </div>
                      </div>

                      <div className="col-lg-4 mb-3 mb-lg-0">
                        <div className="row g-2">
                          <div className="col-6">
                            <small className="text-muted d-block">Treno</small>
                            <span className="fw-semibold">
                              {booking.trip.train.type} {booking.trip.train.train_code}
                            </span>
                          </div>
                          <div className="col-6">
                            <small className="text-muted d-block">Passeggeri</small>
                            <span className="fw-semibold">{booking.passengers}</span>
                          </div>
                          <div className="col-6">
                            <small className="text-muted d-block">Classe</small>
                            <span className="fw-semibold">
                              {booking.class === 'first' ? 'Prima' : 'Seconda'}
                            </span>
                          </div>
                          <div className="col-6">
                            <small className="text-muted d-block">Totale</small>
                            <span className="price-display" style={{fontSize: '1.1rem'}}>
                              {parseFloat(booking.total_price).toFixed(2)} EUR
                            </span>
                          </div>
                        </div>
                      </div>

                      <div className="col-lg-3 text-lg-end">
                        {booking.status === 'confirmed' && (
                          <button 
                            className="btn btn-outline-danger"
                            onClick={() => handleCancel(booking.id)}
                          >
                            <i className="bi bi-x-lg me-1"></i>
                            Cancella
                          </button>
                        )}
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            ))}
          </div>
        )}
      </div>
    </div>
  );
}
