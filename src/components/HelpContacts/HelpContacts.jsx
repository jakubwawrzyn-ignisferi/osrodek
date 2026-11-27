// src/components/HelpContacts/HelpContacts.jsx
// Ramka "Gdzie szukać pomocy" na podstronie standardów ochrony małoletnich:
// telefony pomocowe i kontakt z Młodzieżowym Ośrodkiem Socjoterapii (numery z ulotki ośrodka).
import React from 'react';
import { helplines, units, telHref } from '../../data/site.js';
import styles from './HelpContacts.module.css';

const mos = units.find((unit) => unit.short === 'MOS');

export default function HelpContacts() {
  return (
    <section className={styles.box} aria-labelledby="help-contacts-title">
      <h2 id="help-contacts-title" className={styles.title}>
        Gdzie szukać pomocy
      </h2>

      <div className={styles.grid}>
        <div>
          <h3 className={styles.subtitle}>Bezpłatne telefony zaufania</h3>
          <ul className={styles.list}>
            {helplines.map((line) => (
              <li key={line.number}>
                <a href={telHref(line.number)} className={styles.number}>
                  {line.number}
                </a>
                <span className={styles.label}>{line.label}</span>
              </li>
            ))}
            <li>
              <a href="tel:112" className={styles.number}>
                112
              </a>
              <span className={styles.label}>Numer alarmowy - w sytuacji zagrożenia życia lub zdrowia</span>
            </li>
          </ul>
        </div>

        <div>
          <h3 className={styles.subtitle}>Kontakt z ośrodkiem</h3>
          <ul className={styles.list}>
            {mos.phones.map((phone) => (
              <li key={phone.number}>
                <a href={telHref(phone.number)} className={styles.number}>
                  {phone.number}
                </a>
                <span className={styles.label}>
                  {mos.name} ({mos.short})
                </span>
              </li>
            ))}
            <li>
              <a href={`mailto:${mos.email}`} className={styles.number}>
                {mos.email}
              </a>
              <span className={styles.label}>E-mail</span>
            </li>
          </ul>
        </div>
      </div>
    </section>
  );
}
