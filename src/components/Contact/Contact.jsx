// src/components/Contact/Contact.jsx
// Strona Kontakt: dane Młodzieżowego Ośrodka Socjoterapii z ulotki ośrodka - adres z linkiem
// do mapy oraz telefony, e-mail i strona www (src/data/site.js).
// Mapa nie jest osadzona na stronie (osadzona mapa Google przesyła dane odwiedzających do Google),
// zamiast tego jest link otwierający mapę w nowej karcie.
import React from 'react';
import { Globe, Mail, MapPin, Phone } from 'lucide-react';
import { organization, units, telHref } from '../../data/site.js';
import styles from './Contact.module.css';

const mos = units.find((unit) => unit.short === 'MOS');
const address = `${organization.address.street}, ${organization.address.city}`;
const mapUrl = `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(address)}`;

export default function Contact() {
  return (
    <div className={styles.section}>
      <div className={styles.grid}>
        {/* Adres */}
        <section className={`${styles.card} ${styles.addressCard}`} aria-labelledby="contact-address">
          <span className={styles.icon}>
            <MapPin size={26} aria-hidden="true" />
          </span>
          <h2 id="contact-address" className={styles.cardTitle}>
            Adres
          </h2>
          <p className={styles.address}>
            {mos.name}
            <br />
            w Różanymstoku
            <br />
            {organization.address.street}
            <br />
            {organization.address.city}
          </p>
          <a href={mapUrl} className="btn btn-light" target="_blank" rel="noopener noreferrer">
            Jak dojechać
            <span className="sr-only"> (mapa otwiera się w nowej karcie)</span>
          </a>
        </section>

        {/* Telefony, e-mail, www */}
        <section className={styles.card} aria-labelledby="contact-mos">
          <span className={styles.tag}>{mos.short}</span>
          <h2 id="contact-mos" className={styles.cardTitle}>
            Kontakt do nas
          </h2>

          <ul className={styles.list}>
            {mos.phones.map((phone) => (
              <li key={phone.number}>
                <Phone size={18} aria-hidden="true" className={styles.listIcon} />
                <span className={styles.label}>{phone.label}</span>
                <a href={telHref(phone.number)} className={styles.value}>
                  {phone.number}
                </a>
              </li>
            ))}
            <li>
              <Mail size={18} aria-hidden="true" className={styles.listIcon} />
              <span className={styles.label}>E-mail</span>
              <a href={`mailto:${mos.email}`} className={styles.value}>
                {mos.email}
              </a>
            </li>
            <li>
              <Globe size={18} aria-hidden="true" className={styles.listIcon} />
              <span className={styles.label}>Strona</span>
              <a href={`https://${mos.website}`} className={styles.value}>
                {mos.website}
              </a>
            </li>
          </ul>
        </section>
      </div>
    </div>
  );
}
