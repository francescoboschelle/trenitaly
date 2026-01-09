import { useState, useEffect } from 'react';
import { useParams, useLocation, Link } from 'react-router-dom';
import api from '../utils/api';

export default function TripDetails() {
  const { id } = useParams();
  const location = useLocation();
  const [trip, setTrip] = useState(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  
  // Get search context
  const searchResult = location.state?.searchResult;
  const passengers = location.state?.passengers || 1;

  useEffect(() => {
    fetchTripDetails();
  }, [id]);

  const fetchTripDetails = async () => {
    try {
      const response = await api.get(`/api/trips/${id}`);
      setTrip(response.data.trip);
    } catch (err) {
      setError(err.response?.data?.message || 'Errore nel caricamento del viaggio');
    } finally {
      setLoading(false);
    }
  };

  const formatTime = (timeString) => {
    if (!timeString) return '-';
    return timeString.substring(0, 5);
  };

  const formatDate = (dateString) => {
    const date = new Date(dateString);
    return date.toLocaleDateString('it-IT', { 
      weekday: 'long', 
      year: 'numeric', 
      month: 'long', 
      day: 'numeric' 
    });
  };

  const getStatusBadge = (status) => {
    const statusMap = {
      'scheduled': { class: 'bg-success', text: 'In orario' },
      'delayed': { class: 'bg-warning text-dark', text: 'In ritardo' },
      'cancelled': { class: 'bg-danger', text: 'Cancellato' }
    };
    const statusInfo = statusMap[status] || { class: 'bg-secondary', text: status };
    return <span className={`badge ${statusInfo.class}`}>{statusInfo.text}</span>;
  };

  if (loading) {
    return (
      <div className="main-content">
        <div className="container py-5">
          <div className="text-center">
            <div className="spinner-border text-primary" role="status">
              <span className="visually-hidden">Caricamento...</span>
            </div>
            <p className="mt-3">Caricamento dettagli viaggio...</p>
          </div>
        </div>
      </div>
    );
  }

  if (error) {
    return (
      <div className="main-content">
        <div className="container py-5">
          <div className="alert alert-danger" role="alert">
            <i className="bi bi-exclamation-triangle me-2"></i>
            {error}
          </div>
          <Link to="/" className="btn btn-primary">
            <i className="bi bi-arrow-left me-2"></i>
            Torna alla ricerca
          </Link>
        </div>
      </div>
    );
  }

  if (!trip) {
    return (
      <div className="main-content">
        <div className="container py-5">
          <div className="alert alert-warning" role="alert">
            Viaggio non trovato
          </div>
          <Link to="/" className="btn btn-primary">
            <i className="bi bi-arrow-left me-2"></i>
            Torna alla ricerca
          </Link>
        </div>
      </div>
    );
  }

  return (
    <div className="main-content">
      <div className="container py-4">
        <Link to="/" className="btn btn-outline-secondary mb-4">
          <i className="bi bi-arrow-left me-2"></i>
          Torna alla ricerca
        </Link>

        <div className="card mb-4">
          <div className="card-body">
            <div className="row align-items-center">
              <div className="col-md-8">
                <div className="d-flex align-items-center mb-3">
                  <span className="badge bg-primary me-2">{trip.train?.type}</span>
                  <h2 className="h4 mb-0">{trip.train?.train_code}</h2>
                  <span className="ms-3">{getStatusBadge(trip.status)}</span>
                </div>
                <p className="text-muted mb-0">
                  <i className="bi bi-calendar3 me-2"></i>
                  {formatDate(trip.trip_date)}
                </p>
              </div>
              <div className="col-md-4 text-md-end mt-3 mt-md-0">
                <div className="text-muted small">Compagnia</div>
                <div className="h5">{trip.train?.company || 'Trenitalia'}</div>
              </div>
            </div>
          </div>
        </div>

        {searchResult && (
          <div className="card mb-4 border-primary">
            <div className="card-header bg-primary text-white">
              <i className="bi bi-info-circle me-2"></i>
              Riepilogo della tua ricerca
            </div>
            <div className="card-body">
              <div className="row">
                <div className="col-md-4">
                  <div className="text-muted small">Da</div>
                  <div className="h5">{searchResult.departure_station.name}</div>
                  <div className="h3 text-primary">{searchResult.departure_time}</div>
                </div>
                <div className="col-md-4 text-center d-flex align-items-center justify-content-center">
                  <i className="bi bi-arrow-right h1 text-muted"></i>
                </div>
                <div className="col-md-4 text-md-end">
                  <div className="text-muted small">A</div>
                  <div className="h5">{searchResult.arrival_station.name}</div>
                  <div className="h3 text-primary">{searchResult.arrival_time}</div>
                </div>
              </div>
              <hr />
              <div className="row">
                <div className="col-md-4">
                  <div className="text-muted small">Passeggeri</div>
                  <div className="h5">{passengers}</div>
                </div>
                <div className="col-md-4">
                  <div className="text-muted small">Posti disponibili</div>
                  <div className="h5 text-success">{searchResult.available_seats}</div>
                </div>
                <div className="col-md-4 text-md-end">
                  <div className="text-muted small">Prezzo a persona</div>
                  <div className="h4 text-primary">{parseFloat(searchResult.price).toFixed(2)} €</div>
                </div>
              </div>
            </div>
          </div>
        )}

        <div className="card mb-4">
          <div className="card-header">
            <h5 className="mb-0">
              <i className="bi bi-geo-alt me-2"></i>
              Percorso completo
            </h5>
          </div>
          <div className="card-body">
            {trip.stations && trip.stations.length > 0 ? (
              <div className="table-responsive">
                <table className="table table-hover">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Stazione</th>
                      <th>Arrivo</th>
                      <th>Partenza</th>
                      <th>Prezzo da origine</th>
                    </tr>
                  </thead>
                  <tbody>
                    {trip.stations.map((station, index) => (
                      <tr key={station.id}>
                        <td>
                          <span className="badge bg-secondary">{station.pivot?.stop_order || index + 1}</span>
                        </td>
                        <td>
                          <strong>{station.name}</strong>
                          <br />
                          <small className="text-muted">{station.city}</small>
                        </td>
                        <td>{formatTime(station.pivot?.arrival_time)}</td>
                        <td>{formatTime(station.pivot?.departure_time)}</td>
                        <td>
                          {station.pivot?.price_from_origin 
                            ? `${parseFloat(station.pivot.price_from_origin).toFixed(2)} €` 
                            : '-'}
                        </td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              </div>
            ) : (
              <p className="text-muted">Informazioni sul percorso non disponibili.</p>
            )}
          </div>
        </div>

        <div className="card">
          <div className="card-header">
            <h5 className="mb-0">
              <i className="bi bi-train-front me-2"></i>
              Informazioni treno
            </h5>
          </div>
          <div className="card-body">
            <div className="row">
              <div className="col-md-3">
                <div className="text-muted small">Codice treno</div>
                <div className="h5">{trip.train?.train_code}</div>
              </div>
              <div className="col-md-3">
                <div className="text-muted small">Tipo</div>
                <div className="h5">{trip.train?.type}</div>
              </div>
              <div className="col-md-3">
                <div className="text-muted small">Carrozze</div>
                <div className="h5">{trip.train?.carriages || '-'}</div>
              </div>
              <div className="col-md-3">
                <div className="text-muted small">Posti totali</div>
                <div className="h5">{trip.train?.total_seats || '-'}</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}
