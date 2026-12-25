export function generateSolidityPreview(form) {
    const name = String(form.name || 'MoonToken').replace(/"/g, '').trim() || 'MoonToken';
    const symbol = String(form.symbol || 'MOON').replace(/[^A-Za-z0-9]/g, '').toUpperCase() || 'MOON';
    let contractName = name
        .replace(/[^A-Za-z0-9\s]/g, '')
        .split(/\s+/)
        .filter(Boolean)
        .map((w) => w.charAt(0).toUpperCase() + w.slice(1))
        .join('');
    if (!contractName || /^\d/.test(contractName)) {
        contractName = `MoonToken${contractName}`;
    }

    const totalSupply = String(form.total_supply || '1000000').replace(/[^0-9]/g, '') || '1000000';
    const decimals = Number(form.decimals ?? 18);
    const isMintable = Boolean(form.is_mintable);
    const isBurnable = Boolean(form.is_burnable);
    const isPausable = Boolean(form.is_pausable);
    const hasMaxTx = Boolean(form.has_max_tx);
    const hasMaxWallet = Boolean(form.has_max_wallet);
    const maxTxBps = Number(form.max_tx_bps ?? 200);
    const maxWalletBps = Number(form.max_wallet_bps ?? 300);
    const buyTaxBps = Number(form.buy_tax_bps ?? 0);
    const sellTaxBps = Number(form.sell_tax_bps ?? 0);
    const hasTax = buyTaxBps > 0 || sellTaxBps > 0;
    const marketingWallet = form.marketing_wallet && /^0x[a-fA-F0-9]{40}$/.test(form.marketing_wallet)
        ? form.marketing_wallet
        : '0x0000000000000000000000000000000000000000';

    const imports = ['import "@openzeppelin/contracts/token/ERC20/ERC20.sol";'];
    const inheritance = ['ERC20'];

    if (isBurnable) {
        imports.push('import "@openzeppelin/contracts/token/ERC20/extensions/ERC20Burnable.sol";');
        inheritance.push('ERC20Burnable');
    }
    if (isPausable) {
        imports.push('import "@openzeppelin/contracts/utils/Pausable.sol";');
        inheritance.push('Pausable');
    }

    const needsOwnable = isMintable || isPausable || hasMaxTx || hasMaxWallet || hasTax;
    if (needsOwnable) {
        imports.push('import "@openzeppelin/contracts/access/Ownable.sol";');
        inheritance.push('Ownable');
    }

    const lines = [
        '// SPDX-License-Identifier: MIT',
        'pragma solidity ^0.8.20;',
        '',
        ...imports,
        '',
        '/**',
        ` * @title ${name} (${symbol})`,
        ' * @notice Generated with Moon Launchpad (OpenZeppelin v5 compatible).',
        ' * @dev Review and audit before deploying to mainnet with real value.',
        ' */',
        `contract ${contractName} is ${inheritance.join(', ')} {`,
        `    uint8 private immutable _customDecimals = ${decimals};`,
        `    uint256 public constant INITIAL_SUPPLY = ${totalSupply} * 10 ** ${decimals};`,
    ];

    if (hasMaxTx) {
        lines.push(`    uint256 public maxTxAmount = (INITIAL_SUPPLY * ${maxTxBps}) / 10_000;`);
    }
    if (hasMaxWallet) {
        lines.push(`    uint256 public maxWalletAmount = (INITIAL_SUPPLY * ${maxWalletBps}) / 10_000;`);
    }
    if (hasTax) {
        lines.push(`    uint256 public buyTaxBps = ${buyTaxBps};`);
        lines.push(`    uint256 public sellTaxBps = ${sellTaxBps};`);
        lines.push(`    address public marketingWallet = ${marketingWallet};`);
        lines.push('    mapping(address => bool) public isExcludedFromFee;');
        lines.push('    mapping(address => bool) public isAutomatedMarketMakerPair;');
    }
    if (hasMaxTx || hasMaxWallet) {
        lines.push('    mapping(address => bool) public isExcludedFromLimit;');
    }

    lines.push('');
    lines.push(
        needsOwnable
            ? `    constructor(address initialOwner) ERC20("${name}", "${symbol}") Ownable(initialOwner) {`
            : `    constructor() ERC20("${name}", "${symbol}") {`
    );

    if (needsOwnable) {
        lines.push('        _mint(initialOwner, INITIAL_SUPPLY);');
        if (hasTax) {
            lines.push('        isExcludedFromFee[initialOwner] = true;');
            lines.push('        isExcludedFromFee[address(this)] = true;');
            lines.push('        if (marketingWallet == address(0)) {');
            lines.push('            marketingWallet = initialOwner;');
            lines.push('        }');
        }
        if (hasMaxTx || hasMaxWallet) {
            lines.push('        isExcludedFromLimit[initialOwner] = true;');
            lines.push('        isExcludedFromLimit[address(this)] = true;');
        }
    } else {
        lines.push('        _mint(msg.sender, INITIAL_SUPPLY);');
    }

    lines.push('    }');
    lines.push('');
    lines.push('    function decimals() public view virtual override returns (uint8) {');
    lines.push('        return _customDecimals;');
    lines.push('    }');

    if (isMintable) {
        lines.push('');
        lines.push('    function mint(address to, uint256 amount) external onlyOwner {');
        lines.push('        _mint(to, amount);');
        lines.push('    }');
    }
    if (isPausable) {
        lines.push('');
        lines.push('    function pause() external onlyOwner {');
        lines.push('        _pause();');
        lines.push('    }');
        lines.push('');
        lines.push('    function unpause() external onlyOwner {');
        lines.push('        _unpause();');
        lines.push('    }');
    }
    if (hasTax) {
        lines.push('');
        lines.push('    function setTaxes(uint256 _buyTaxBps, uint256 _sellTaxBps) external onlyOwner {');
        lines.push('        require(_buyTaxBps <= 1000 && _sellTaxBps <= 1000, "Tax capped at 10%");');
        lines.push('        buyTaxBps = _buyTaxBps;');
        lines.push('        sellTaxBps = _sellTaxBps;');
        lines.push('    }');
    }
    if (isPausable || hasMaxTx || hasMaxWallet || hasTax) {
        lines.push('');
        lines.push('    function _update(address from, address to, uint256 value) internal override {');
        if (isPausable) {
            lines.push('        require(!paused(), "Token transfers are paused");');
        }
        if (hasMaxTx) {
            lines.push('        if (from != address(0) && to != address(0) && !isExcludedFromLimit[from] && !isExcludedFromLimit[to]) {');
            lines.push('            require(value <= maxTxAmount, "Exceeds max transaction limit");');
            lines.push('        }');
        }
        if (hasMaxWallet) {
            lines.push('        if (to != address(0) && !isExcludedFromLimit[to]) {');
            lines.push('            require(balanceOf(to) + value <= maxWalletAmount, "Exceeds max wallet limit");');
            lines.push('        }');
        }
        if (hasTax) {
            lines.push('        if (from != address(0) && to != address(0) && !isExcludedFromFee[from] && !isExcludedFromFee[to]) {');
            lines.push('            uint256 feeBps = 0;');
            lines.push('            if (isAutomatedMarketMakerPair[from]) feeBps = buyTaxBps;');
            lines.push('            else if (isAutomatedMarketMakerPair[to]) feeBps = sellTaxBps;');
            lines.push('            if (feeBps > 0) {');
            lines.push('                uint256 fee = (value * feeBps) / 10_000;');
            lines.push('                super._update(from, marketingWallet, fee);');
            lines.push('                value -= fee;');
            lines.push('            }');
            lines.push('        }');
        }
        lines.push('        super._update(from, to, value);');
        lines.push('    }');
    }

    lines.push('}');
    return `${lines.join('\n')}\n`;
}
