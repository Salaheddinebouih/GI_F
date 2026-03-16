import React, { useState, useEffect } from 'react';

const HomeSlides = () => {
  const [pageData, setPageData] = useState(null);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    const fetchData = async () => {
      try {
        const response = await fetch('http://localhost:8000/api/pages/home');
        const data = await response.json();
        setPageData(data.data);
      } catch (error) {
        console.error('Erreur:', error);
      } finally {
        setLoading(false);
      }
    };

    fetchData();
  }, []);

  if (loading) return <div>Chargement...</div>;
  if (!pageData?.settings?.home_slides) return null;

  const buildStorageUrl = (path) => {
    if (!path) return null;
    if (path.startsWith('http://') || path.startsWith('https://')) return path;
    return `http://localhost:8000/storage/${path}`;
  };

  return (
    <div className="home-slides">
      {pageData.settings.home_slides.map((slide, index) => (
        <div key={index} className="slide-item">
          <img
            src={buildStorageUrl(slide.background_image) || '/images/fallback-slide.jpg'}
            alt={slide.title || `slide-${index + 1}`}
            onError={(e) => {
              e.currentTarget.src = '/images/fallback-slide.jpg';
            }}
            style={{ width: '100%', maxHeight: 420, objectFit: 'cover' }}
          />
          <h2>{slide.title}</h2>
          <p>{slide.description}</p>
          <div className="slide-number" style={{ fontSize: '24px', fontWeight: 'bold', marginTop: '10px' }}>
            {index + 1}
          </div>
        </div>
      ))}
    </div>
  );
};

export default HomeSlides;
