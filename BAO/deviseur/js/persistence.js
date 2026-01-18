function saveState() {
    const quoteArray = Array.from(state.quote.entries());
    const saveData = {
        quote: quoteArray,
        discountRate: state.discountRate,
        generalComment: state.generalComment
    };
    localStorage.setItem('deviseurState', JSON.stringify(saveData));
}

function loadState() {
    const saved = localStorage.getItem('deviseurState');
    if (saved) {
        try {
            const data = JSON.parse(saved);
            if (Array.isArray(data.quote)) {
                state.quote = new Map(data.quote);
            }
            if (typeof data.discountRate === 'number') {
                state.discountRate = data.discountRate;
            }
            if (data.generalComment) {
                state.generalComment = data.generalComment;
            }
            renderQuote();
            updateDiscountRate(state.discountRate);
            if (elements.generalComment) elements.generalComment.value = state.generalComment;
        } catch (e) {
            console.error("Failed to load state", e);
        }
    }
}
