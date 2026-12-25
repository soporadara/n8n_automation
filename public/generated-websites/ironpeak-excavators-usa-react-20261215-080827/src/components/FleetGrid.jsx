import React, { useState } from 'react';
import { FLEET_MACHINES } from '../data/fleet';

const CATEGORIES = [
  'All Machines',
  'Mini Excavators',
  'Skid Steer Track Loaders',
  'Wheel Loaders',
  'Forklifts'
];

function formatUSD(amount) {
  return new Intl.NumberFormat('en-US', {
    style: 'currency',
    currency: 'USD',
    maximumFractionDigits: 0
  }).format(amount);
}

export default function FleetGrid({ onOpenQuote }) {
  const [selectedCategory, setSelectedCategory] = useState('All Machines');
  const [activeImageByMachine, setActiveImageByMachine] = useState({});
  const [inspectedMachine, setInspectedMachine] = useState(null);
  const [modalImageIdx, setModalImageIdx] = useState(0);

  const visibleMachines =
    selectedCategory === 'All Machines'
      ? FLEET_MACHINES
      : FLEET_MACHINES.filter((m) => m.category === selectedCategory);

  const openInspect = (machine) => {
    setInspectedMachine(machine);
    setModalImageIdx(activeImageByMachine[machine.id] || 0);
  };

  return (
    <section id="fleet" className="section-block section-surface">
      <div className="container">
        <div className="section-header">
          <div>
            <span className="section-kicker">01 // FLAGSHIP COMMERCIAL FLEET</span>
            <h2 className="section-title">Four Core Machine Platforms. Zero Compromise.</h2>
          </div>
          <p className="section-desc">
            Click any of the 5 inspection angles per machine or open the Quick-Inspect Spec Drawer
            for complete hydraulic, dimensional, and warranty engineering data.
          </p>
        </div>

        <div className="filter-bar" role="tablist" aria-label="Filter equipment by category">
          {CATEGORIES.map((cat) => (
            <button
              key={cat}
              type="button"
              role="tab"
              aria-selected={selectedCategory === cat}
              className={`filter-pill ${selectedCategory === cat ? 'is-active' : ''}`}
              onClick={() => setSelectedCategory(cat)}
            >
              {cat}
            </button>
          ))}
        </div>

        <div className="fleet-grid">
          {visibleMachines.map((machine) => {
            const activeIdx = activeImageByMachine[machine.id] || 0;
            const currentImg = machine.images[activeIdx];

            return (
              <article key={machine.id} className="machine-card">
                <div className="machine-card__head">
                  <div className="machine-card__meta">
                    <span className="mono-tag">{machine.code}</span>
                    <span className="cat-tag">{machine.category}</span>
                  </div>
                  <span className="stock-pill">{machine.availability}</span>
                </div>

                <div className="machine-stage">
                  <span className="machine-badge">{machine.badge}</span>
                  <img
                    src={currentImg.src}
                    alt={`${machine.name} — ${currentImg.label}`}
                    className="machine-stage__img"
                    loading="lazy"
                  />
                  <div className="machine-stage__caption">
                    <span>ANGLE 0{activeIdx + 1}/05</span>
                    <strong>{currentImg.label}</strong>
                  </div>
                </div>

                <div className="thumb-strip" role="group" aria-label={`${machine.name} photo angles`}>
                  {machine.images.map((img, idx) => (
                    <button
                      key={`${machine.id}-${idx}`}
                      type="button"
                      className={`thumb-btn ${activeIdx === idx ? 'is-active' : ''}`}
                      onClick={() =>
                        setActiveImageByMachine((prev) => ({ ...prev, [machine.id]: idx }))
                      }
                      title={img.label}
                    >
                      <img src={img.src} alt={img.label} loading="lazy" />
                    </button>
                  ))}
                </div>

                <div className="machine-card__body">
                  <h3 className="machine-title">{machine.name}</h3>
                  <p className="machine-tagline">{machine.tagline}</p>

                  <div className="machine-kpi-row">
                    <div className="machine-kpi">
                      <span>OP WEIGHT</span>
                      <strong>{machine.specs.operatingWeight.split(' (')[0]}</strong>
                    </div>
                    <div className="machine-kpi">
                      <span>HORSEPOWER</span>
                      <strong>{machine.specs.horsepower.split(' @')[0]}</strong>
                    </div>
                    <div className="machine-kpi">
                      <span>HYDRAULICS</span>
                      <strong>{machine.specs.hydraulicFlow.split(' @')[0]}</strong>
                    </div>
                  </div>

                  <ul className="machine-highlights">
                    {machine.highlights.slice(0, 3).map((item, i) => (
                      <li key={i}>{item}</li>
                    ))}
                  </ul>

                  <div className="machine-card__footer">
                    <div className="price-block">
                      <span className="price-label">DIRECT COMMERCIAL PRICE</span>
                      <div className="price-row">
                        <strong className="price-amount">{formatUSD(machine.price)}</strong>
                        <span className="price-mo">or est. ${machine.monthlyEstimate}/mo*</span>
                      </div>
                    </div>

                    <div className="card-btn-group">
                      <button
                        type="button"
                        className="btn btn-outline"
                        onClick={() => openInspect(machine)}
                      >
                        Quick Inspect
                      </button>
                      <a href="#store" className="btn btn-primary">
                        Order Now
                      </a>
                    </div>
                  </div>
                </div>
              </article>
            );
          })}
        </div>
      </div>

      {inspectedMachine && (
        <div
          className="modal-backdrop"
          role="dialog"
          aria-modal="true"
          aria-labelledby="inspect-modal-title"
          onClick={() => setInspectedMachine(null)}
        >
          <div className="inspect-drawer" onClick={(e) => e.stopPropagation()}>
            <div className="inspect-drawer__head">
              <div>
                <span className="mono-tag">
                  {inspectedMachine.code} // {inspectedMachine.category.toUpperCase()}
                </span>
                <h3 id="inspect-modal-title">{inspectedMachine.name}</h3>
              </div>
              <button
                type="button"
                className="modal-close"
                aria-label="Close inspection drawer"
                onClick={() => setInspectedMachine(null)}
              >
                ✕
              </button>
            </div>

            <div className="inspect-drawer__content">
              <div className="inspect-gallery">
                <div className="inspect-main-img-wrap">
                  <img
                    src={inspectedMachine.images[modalImageIdx].src}
                    alt={inspectedMachine.images[modalImageIdx].label}
                  />
                  <div className="inspect-img-label">
                    ANGLE 0{modalImageIdx + 1}: {inspectedMachine.images[modalImageIdx].label}
                  </div>
                </div>
                <div className="thumb-strip">
                  {inspectedMachine.images.map((img, idx) => (
                    <button
                      key={idx}
                      type="button"
                      className={`thumb-btn ${modalImageIdx === idx ? 'is-active' : ''}`}
                      onClick={() => setModalImageIdx(idx)}
                    >
                      <img src={img.src} alt={img.label} />
                    </button>
                  ))}
                </div>
              </div>

              <p className="inspect-summary">{inspectedMachine.summary}</p>

              <div className="inspect-specs-grid">
                <div>
                  <span>Operating Weight</span>
                  <strong>{inspectedMachine.specs.operatingWeight}</strong>
                </div>
                <div>
                  <span>Engine Assembly</span>
                  <strong>{inspectedMachine.specs.engine}</strong>
                </div>
                <div>
                  <span>Rated Power</span>
                  <strong>{inspectedMachine.specs.horsepower}</strong>
                </div>
                <div>
                  <span>Dig / Lift Envelope</span>
                  <strong>{inspectedMachine.specs.maxDigDepth}</strong>
                </div>
                <div>
                  <span>Reach / Dump Spec</span>
                  <strong>{inspectedMachine.specs.maxReach}</strong>
                </div>
                <div>
                  <span>Breakout / Rated Load</span>
                  <strong>{inspectedMachine.specs.breakoutForce}</strong>
                </div>
                <div>
                  <span>Hydraulic Circuit</span>
                  <strong>{inspectedMachine.specs.hydraulicFlow}</strong>
                </div>
                <div>
                  <span>Travel Speed</span>
                  <strong>{inspectedMachine.specs.travelSpeed}</strong>
                </div>
                <div>
                  <span>Machine Width</span>
                  <strong>{inspectedMachine.specs.machineWidth}</strong>
                </div>
                <div>
                  <span>Fuel Capacity</span>
                  <strong>{inspectedMachine.specs.fuelCapacity}</strong>
                </div>
                <div>
                  <span>Coupler Interface</span>
                  <strong>{inspectedMachine.specs.couplerType}</strong>
                </div>
                <div>
                  <span>Commercial Warranty</span>
                  <strong>{inspectedMachine.specs.warranty}</strong>
                </div>
              </div>

              <div className="inspect-drawer__actions">
                <div>
                  <span className="price-label">FACTORY DIRECT</span>
                  <div className="price-amount">{formatUSD(inspectedMachine.price)}</div>
                </div>
                <div className="card-btn-group">
                  <button
                    type="button"
                    className="btn btn-outline"
                    onClick={() => {
                      const m = inspectedMachine;
                      setInspectedMachine(null);
                      onOpenQuote(m.name);
                    }}
                  >
                    Request Freight Quote
                  </button>
                  <a
                    href="#store"
                    className="btn btn-primary"
                    onClick={() => setInspectedMachine(null)}
                  >
                    Proceed to Store
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      )}
    </section>
  );
}
