import React, { useState, useEffect } from 'react';
import { Routes, Route, NavLink, Navigate } from 'react-router-dom';

const config = window.STREETART_CONFIG || {
  baseUrl: 'http://localhost/street-art-shop',
  userName: 'Artista'
};

function CartView() {
  const [items, setItems] = useState([]);
  const [total, setTotal] = useState(0);
  const [loading, setLoading] = useState(true);
  const [feedback, setFeedback] = useState('');

  const fetchCart = async () => {
    setLoading(true);
    try {
      const res = await fetch(`${config.baseUrl}/api/cart.php`);
      const data = await res.json();
      if (data.status === 'success') {
        setItems(data.items || []);
        setTotal(data.total || 0);
      }
    } catch (err) {
      console.error('Erro ao carregar carrinho:', err);
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    fetchCart();
  }, []);

  const updateQuantity = async (cartId, newQtd) => {
    const res = await fetch(`${config.baseUrl}/api/cart.php`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ operation: 'updateQtd', cartId, cartQtd: newQtd })
    });
    const data = await res.json();
    if (data.status === 'success') {
      setItems(data.items);
      setTotal(data.total);
    }
  };

  const removeItem = async (cartId) => {
    const res = await fetch(`${config.baseUrl}/api/cart.php?cartId=${cartId}`, {
      method: 'DELETE'
    });
    const data = await res.json();
    if (data.status === 'success') {
      setItems(data.items);
      setTotal(data.total);
    }
  };

  const handleCheckout = async () => {
    const res = await fetch(`${config.baseUrl}/api/cart.php`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ operation: 'checkout' })
    });
    const data = await res.json();
    if (data.status === 'success') {
      setFeedback(data.message);
      setItems([]);
      setTotal(0);
    }
  };

  if (loading) {
    return <div className="alert alert-light text-center">Sincronizando seu carrinho via AJAX...</div>;
  }

  return (
    <div className="card shadow-sm border-0">
      <div className="card-header bg-dark text-warning fw-bold d-flex justify-content-between align-items-center">
        <span>🛒 Meu Carrinho de Compras</span>
        <a href={`${config.baseUrl}/index.php?module=product&action=list`} className="btn btn-sm btn-outline-light">
          + Continuar Comprando no Catálogo
        </a>
      </div>
      <div className="card-body">
        {feedback && (
          <div className="alert alert-success fw-bold">{feedback}</div>
        )}

        {items.length === 0 ? (
          <div className="text-center py-4">
            <p className="text-muted mb-3">Seu carrinho está vazio no momento.</p>
            <a href={`${config.baseUrl}/index.php?module=product&action=list`} className="btn btn-warning fw-bold">
              Explorar Sprays, Markers & Gravuras
            </a>
          </div>
        ) : (
          <>
            <div className="table-responsive">
              <table className="table align-middle">
                <thead className="table-light">
                  <tr>
                    <th>Produto</th>
                    <th>Preço Unit.</th>
                    <th style={{ width: '160px' }}>Quantidade</th>
                    <th>Subtotal</th>
                    <th className="text-end">Ação</th>
                  </tr>
                </thead>
                <tbody>
                  {items.map((item) => (
                    <tr key={item.cartId}>
                      <td>
                        <div className="d-flex align-items-center">
                          <img
                            src={item.productImage}
                            alt={item.productName}
                            width="48"
                            height="48"
                            className="rounded me-3"
                            style={{ objectFit: 'cover' }}
                          />
                          <div>
                            <div className="fw-bold">{item.productName}</div>
                            <small className="text-muted">{item.brandName}</small>
                          </div>
                        </div>
                      </td>
                      <td>R$ {Number(item.productPrice).toFixed(2).replace('.', ',')}</td>
                      <td>
                        <div className="input-group input-group-sm">
                          <button
                            className="btn btn-outline-secondary"
                            onClick={() => updateQuantity(item.cartId, item.cartQtd - 1)}
                          >
                            -
                          </button>
                          <input
                            type="text"
                            className="form-control text-center"
                            readOnly
                            value={item.cartQtd}
                          />
                          <button
                            className="btn btn-outline-secondary"
                            onClick={() => updateQuantity(item.cartId, item.cartQtd + 1)}
                          >
                            +
                          </button>
                        </div>
                      </td>
                      <td className="fw-bold text-success">
                        R$ {Number(item.subtotal).toFixed(2).replace('.', ',')}
                      </td>
                      <td className="text-end">
                        <button
                          className="btn btn-sm btn-outline-danger"
                          onClick={() => removeItem(item.cartId)}
                        >
                          Remover
                        </button>
                      </td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>

            <div className="d-flex flex-column flex-md-row justify-content-between align-items-center border-top pt-3 mt-3">
              <div className="fs-4 fw-bold">
                Total do Pedido: <span className="text-success">R$ {Number(total).toFixed(2).replace('.', ',')}</span>
              </div>
              <button onClick={handleCheckout} className="btn btn-success btn-lg fw-bold mt-2 mt-md-0">
                ✅ Finalizar Compra
              </button>
            </div>
          </>
        )}
      </div>
    </div>
  );
}

function AiConsultantView() {
  const [prompt, setPrompt] = useState('');
  const [reply, setReply] = useState('');
  const [source, setSource] = useState('');
  const [loading, setLoading] = useState(false);

  const suggestions = [
    'Qual spray e cap você recomenda para traços finos em mural externo?',
    'Quero começar no graffiti em tela/blackbook, quais marcadores devo comprar?',
    'Como funciona a conservação das gravuras seriadas?'
  ];

  const handleAsk = async (e) => {
    e.preventDefault();
    if (prompt.trim().length < 3) return;

    setLoading(true);
    setReply('');
    try {
      const res = await fetch(`${config.baseUrl}/api/ai_consultant.php`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ prompt })
      });
      const data = await res.json();
      if (data.status === 'success') {
        setReply(data.reply);
        setSource(data.source);
      } else {
        setReply(data.message || 'Erro ao consultar a IA.');
      }
    } catch (err) {
      setReply('Falha de comunicação com o endpoint /api/ai_consultant.php.');
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="card shadow-sm border-0">
      <div className="card-header bg-dark text-info fw-bold">
        🤖 Consultor IA de Arte Urbana
      </div>
      <div className="card-body">
        <p className="text-secondary small mb-3">
          Olá, <strong>{config.userName}</strong>! Descreva o estilo de mural, superfície ou técnica que você pretende executar e nossa IA recomendará os melhores materiais do acervo.
        </p>

        <div className="mb-3 d-flex flex-wrap gap-2">
          {suggestions.map((s, idx) => (
            <button
              key={idx}
              type="button"
              className="btn btn-sm btn-outline-secondary"
              onClick={() => setPrompt(s)}
            >
              💡 {s}
            </button>
          ))}
        </div>

        <form onSubmit={handleAsk}>
          <div className="mb-3">
            <textarea
              className="form-control"
              rows="3"
              placeholder="Ex: Preciso pintar um muro de concreto rústico com preenchimento rápido..."
              value={prompt}
              onChange={(e) => setPrompt(e.target.value)}
              required
            />
          </div>
          <button type="submit" className="btn btn-dark fw-bold" disabled={loading}>
            {loading ? 'Consultando...' : 'Perguntar ao Consultor IA'}
          </button>
        </form>

        {reply && (
          <div className="mt-4 p-3 bg-light border-start border-4 border-warning rounded">
            <div className="small text-muted fw-bold mb-2">Fonte: {source}</div>
            <div style={{ whiteSpace: 'pre-line' }}>{reply}</div>
          </div>
        )}
      </div>
    </div>
  );
}

export default function App() {
  return (
    <div>
      <div className="d-flex justify-content-between align-items-center bg-white p-3 rounded shadow-sm mb-3">
        <div>
          <span className="fw-bold">Área Interativa do Cliente</span>
        </div>
        <div className="btn-group">
          <NavLink
            to="/cart"
            className={({ isActive }) =>
              `btn btn-sm fw-bold ${isActive ? 'btn-dark text-warning' : 'btn-outline-dark'}`
            }
          >
            🛒 Meu Carrinho
          </NavLink>
          <NavLink
            to="/ai-consultant"
            className={({ isActive }) =>
              `btn btn-sm fw-bold ${isActive ? 'btn-dark text-info' : 'btn-outline-dark'}`
            }
          >
            🤖 Consultor IA
          </NavLink>
        </div>
      </div>

      <Routes>
        <Route path="/" element={<Navigate to="/cart" replace />} />
        <Route path="/cart" element={<CartView />} />
        <Route path="/ai-consultant" element={<AiConsultantView />} />
      </Routes>
    </div>
  );
}