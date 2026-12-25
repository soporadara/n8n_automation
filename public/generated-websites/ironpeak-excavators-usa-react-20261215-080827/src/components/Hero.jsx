import React, { useState } from 'react';
import { TRUST_STATS } from '../data/fleet';

const HERO_SHOWCASE = [
  {
    id: 'v900',
    label: 'V900 Track Loader',
    code: 'IP-CTL900',
    image: '../_assets/hero-v900-three-colors.png',
    caption: 'Multi-Finish Commercial Fleet — Alpine Yellow, Cobalt Blue & Utility Red',
    metricA: '4.1 PSI Ground Pressure',
    metricB: '14.5 GPM Aux Flow',
    metricC: 'Kubota D1105 Diesel'
  },
  {
    id: 'ex27',
    label: 'IP-27X Excavator',
    code: 'IP-EX27',
    image: '../_assets/excavator-crisp.png',
    caption: 'Zero-Tail Swing 2.7-Ton Utility Excavator with Hydraulic Thumb',
    metricA: '9 ft 4 in Dig Depth',
    metricB: '15.8 GPM Load-Sensing',
    metricC: '5,950 lb Op Weight'
  },
  {
    id: 'wl420',
    label: 'WL-420 Wheel Loader',
    code: 'IP-WL420',
    image: '../_assets/loader-blue.png',
    caption: '4WD Articulated Compact Wheel Loader — 1.1 yd³ Bucket Capacity',
    metricA: '49.6 HP Turbo Diesel',
    metricB: '40° Pivot Articulation',
    metricC: '7,600 lbf Breakout'
  }
];

export default function Hero({ onOpenQuote }) {
  const [activeSlide, setActiveSlide] = useState(0);
  const current = HERO_SHOWCASE[activeSlide];

  return (
    <section id="top" className="hero-section">
      <div className="container">
        <div className="hero-grid">
          <div className="hero-copy">
            <div className="eyebrow-pill">
              <span className="eyebrow-code">SPEC // CLASS 5</span>
              <span>US HEAVY EQUIPMENT DEALERSHIP</span>
            </div>

            <h1 className="hero-title">
              PRECISION COMPACT EARTHMOVING FOR AMERICAN FLEETS.
            </h1>

            <p className="hero-subtitle">
              Factory-direct mini excavators, compact track loaders, articulated wheel loaders, and
              yard forklifts. Inspected in Denver &amp; Salt Lake City, backed by Kubota Tier 4 Final
              powertrains, and delivered direct to your jobsite across all 48 states.
            </p>

            <div className="hero-cta-row">
              <a href="#fleet" className="btn btn-primary btn-lg">
                Inspect 4 Flagship Models
              </a>
              <a href="#store" className="btn btn-secondary btn-lg">
                Live Storefront &amp; Pricing
              </a>
              <button
                type="button"
                className="btn btn-ghost btn-lg"
                onClick={() => onOpenQuote(null)}
              >
                Build Fleet Quote →
              </button>
            </div>

            <div className="hero-cert-strip">
              <span>✓ ZERO DEALER PREP FEES</span>
              <span>✓ SECTION 179 ELIGIBLE</span>
              <span>✓ SAME-DAY US PARTS DESK</span>
            </div>
          </div>

          <div className="hero-visual">
            <div className="blueprint-frame">
              <div className="blueprint-frame__top">
                <span className="mono-tag">{current.code} // LIVE UNIT</span>
                <span className="mono-tag mono-tag--blue">IN STOCK — READY TO SHIP</span>
              </div>

              <div className="blueprint-stage">
                <img
                  src={current.image}
                  alt={current.caption}
                  className="blueprint-stage__img"
                />
              </div>

              <div className="blueprint-caption">{current.caption}</div>

              <div className="blueprint-metrics">
                <div className="b-metric">
                  <span className="b-metric__label">SPEC 01</span>
                  <strong>{current.metricA}</strong>
                </div>
                <div className="b-metric">
                  <span className="b-metric__label">SPEC 02</span>
                  <strong>{current.metricB}</strong>
                </div>
                <div className="b-metric">
                  <span className="b-metric__label">SPEC 03</span>
                  <strong>{current.metricC}</strong>
                </div>
              </div>

              <div className="hero-switcher" role="tablist" aria-label="Featured machinery preview">
                {HERO_SHOWCASE.map((item, idx) => (
                  <button
                    key={item.id}
                    type="button"
                    role="tab"
                    aria-selected={activeSlide === idx}
                    className={`hero-switcher__btn ${activeSlide === idx ? 'is-active' : ''}`}
                    onClick={() => setActiveSlide(idx)}
                  >
                    <span className="mono-mini">0{idx + 1}</span>
                    <span>{item.label}</span>
                  </button>
                ))}
              </div>
            </div>
          </div>
        </div>

        <div className="trust-stats-grid" aria-label="Dealership trust metrics">
          {TRUST_STATS.map((stat) => (
            <div key={stat.index} className="trust-stat-card">
              <div className="trust-stat-card__top">
                <span className="mono-index">{stat.index}</span>
                <span className="trust-stat-card__label">{stat.label}</span>
              </div>
              <div className="trust-stat-card__value">{stat.value}</div>
              <p className="trust-stat-card__detail">{stat.detail}</p>
            </div>
          ))}
        </div>
      </div>
    </section>
  );
}
